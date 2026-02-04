<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Device;
use App\Models\Organization;
use Illuminate\Http\Request;
use Rats\Zkteco\Lib\ZKTeco;
use App\Services\DeviceConnectionService;

class DashboardController extends Controller
{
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

                    foreach ($users as &$user) {
                        $user['device_id'] = $device->device_id;
                        
                    }

                    foreach ($users as $user) {
                        $all_users[] = $user;
                    }
                    
                    $zk->disconnect();
                } else {
                    $errorMsg = $connection['error'] ?? 'Connection failed';
                    $errors[] = ['msg' => 'The device '. $device->name . ' is not connected. ' . $errorMsg];
                    continue;
                }
            } else {
                continue;
            }
        }
        $user_count = count($all_users);
        $device_count = Device::count();
        $todays_attendance = Attendance::whereDate('punch_time', today()->format('Y-m-d'))->count();
        $org_name = Organization::first()->name;

        return view('dashboard', compact('user_count', 'device_count', 'todays_attendance', 'org_name'));
    }

  
}
