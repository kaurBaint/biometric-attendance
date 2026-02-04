<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;
use Rats\Zkteco\Lib\ZKTeco;
use App\Services\DeviceConnectionService;

use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $devices = Device::orderBy('device_id')->get();
        $all_users = array();
        $errors = [];

        foreach ($devices as $device) {
            if ($device->device_ip) {
                $connection = DeviceConnectionService::connectWithRetry($device->device_ip, 4370);

                if ($connection['success'] && $connection['zk']) {
                    $zk = $connection['zk'];
                    $zk->disableDevice();
                    $users = $zk->getUser();
                    
                    if(count($users) > 0){
                        $last_user = end($users)['userid'];
                        foreach ($users as &$user) {
                            $user['device_id'] = $device->device_id;
                            if($user['userid'] == $last_user){
                                unset($user);
                            }
                        }
    
                        foreach ($users as $key => $user ) {
                            $all_users[] = $user;
                        }
                    }
                    
                    $zk->disconnect();
                } else {
                    $errorMsg = $connection['error'] ?? 'Connection failed';
                    $errors[] = ['msg' => 'Device '. $device->name . ' not connected. ' . $errorMsg];
                    continue;
                }
            } else {
                continue;
            }
        }

        return view('pages.users.index',compact('all_users', 'errors' ));
      
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $devices = Device::all();
        return view('pages.users.create', compact('devices'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      
            $request->validate([
                'device_id' => 'required|exists:devices,id',
                'name' => 'required',
            ]);

            $device = Device::findOrFail($request->device_id);
            $connection = DeviceConnectionService::connectWithRetry($device->device_ip, 4370);
            if($connection['success'] && $connection['zk']){
                $zk = $connection['zk'];
                $zk->disableDevice();
                $users = $zk->getUser();
    
                $last_uid = end($users)['uid']?? 0;
                $last_userid = end($users)['userid']?? 0;
                $uid =  $last_uid + 1;
                $userid = $last_userid +1;
                $name = $request->name;
                $role = (int)$request->role?? 0;
                $password = $request->password;
                $cardno = $request->cardno;
                $zk->setUser($uid , $userid , $name , $role , $password , $cardno);
                $zk->disconnect();
                return redirect()->back()->with('success', 'User added to device successfully.');

            }else{
                $errorMsg = $connection['error'] ?? 'Connection failed';
                return redirect()->back()->with('error', 'Device '. $device->name . ' not connected. ' . $errorMsg);
            }

    }

    /**
     * Display the specified resource.
     */
    public function show_single(Request $request)
    {
        $device = Device::findOrFail($request->device_id);
        if($device->device_ip){
            $uid = $request->uid;
            $userid = $request->userid;
            $name = $request->name;
            $role = (int)$request->role;
            $password = $request->password;
            $cardno = $request->cardno;
    
            $connection = DeviceConnectionService::connectWithRetry($device->device_ip, 4370);
            if($connection['success'] && $connection['zk']){
                $zk = $connection['zk'];
                $userfingerprints=$zk->getFingerprint($request->uid);
                $zk->disconnect();
                return view('pages.users.show',compact(
                    'uid','userid','name',
                    'role','password','cardno','userfingerprints',
                ));
            } else{
                $errorMsg = $connection['error'] ?? 'Connection failed';
                return redirect()->back()->with('error', 'Device '. $device->name . ' not connected. ' . $errorMsg);
            }

        } else {
            return redirect()->back()->with('error', 'Device '. $device->name . ' not connected. Set the correct IP/Domain.');
        }     
       
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($uid, $device_id)
    {

        $device = Device::findOrFail($device_id);
       
        if($device->device_ip){
            $connection = DeviceConnectionService::connectWithRetry($device->device_ip, 4370);
            if($connection['success'] && $connection['zk']){
                $zk = $connection['zk'];
                $zk->disableDevice();  
                $zk->removeUser($uid);
                $zk->disconnect();
                return redirect()->back()->with('success', 'User removed from device successfully.');
            }else{
                $errorMsg = $connection['error'] ?? 'Connection failed';
                return redirect()->back()->with('error', 'Device '. $device->name . ' not connected. ' . $errorMsg);
            }
           
        }else {
            return redirect()->back()->with('error', 'Device '. $device->name . ' not connected. Set the correct IP/Domain.');
        }      
    }


 
public function export()
{
    $devices = Device::orderBy('device_id')->get();
    $all_users = [];

    foreach ($devices as $device) {
        if ($device->device_ip) {
            $connection = DeviceConnectionService::connectWithRetry($device->device_ip, 4370);

            if ($connection['success'] && $connection['zk']) {
                $zk = $connection['zk'];
                $zk->disableDevice();
                $users = $zk->getUser();

                if (count($users) > 0) {
                    $last_user = end($users)['userid'];
                    foreach ($users as &$user) {
                        $user['device_id'] = $device->device_id;
                        if ($user['userid'] == $last_user) {
                            unset($user);
                        }
                    }

                    foreach ($users as $key => $user) {
                        $all_users[] = $user;
                    }
                }
                
                $zk->disconnect();
            } else {
                // Handle connection error
                continue;
            }
        } else {
            // Handle missing device IP
            continue;
        }
    }

    return Excel::download(new UsersExport($all_users), 'users.xlsx');
}


}
