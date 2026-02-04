<?php
namespace Absiddik\ZktCloud;

use Psr\Http\Message\ServerRequestInterface;
use React\Http\HttpServer;
use React\Http\Message\Response;
use React\Socket\SocketServer;

class ZKTCloud {

protected $address;

  protected $machineId;

  protected $request;
  
  protected $dbConn;

  public function __construct($address)
  {
    $this->address = $address;

	$this->dbConn = new \PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $this->dbConn->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
  }

public function run(){
    $http = new HttpServer(function(ServerRequestInterface $req){
      $this->request = $req;
date_default_timezone_set("Asia/Kolkata");

      return $this->handleServer($req);
    });

    $socket = new SocketServer($this->address);
    $http->listen($socket);

    echo 'Listening on ' . str_replace('tcp:', 'http:', $socket->getAddress()) . PHP_EOL;
  }



  protected function handleServer($request){
    

    if($this->hasSerialNumber())
    {
      return $this->proceed();
    }

    if($this->hasOperlog())
    {
      return $this->proceed();
    }


    /**
     * 
     * Attendance Log
     */
    if($this->hasAttlog())
    {
      $attendanceLogs = $this->parseAttLog($this->getDeviceAttLog());
      $serialNo = $this->getSerialNumber();

     try {
        // save to database
      $stmt = $this->dbConn->prepare("INSERT INTO att_log (user_id, log_date, log_time, log_status, device_sn)
      VALUES (:user_id, :log_date, :log_time, :log_status, :device_sn)");
      $stmt->bindParam(':user_id', $user_id);
      $stmt->bindParam(':log_date', $date);
      $stmt->bindParam(':log_time', $time);
      $stmt->bindParam(':log_status', $status);
	  $stmt->bindParam(':device_sn', $deviceId);

      // insert each row
      foreach ($attendanceLogs as $log) {
        $user_id = $log['user_id'];
        $date = $log['date'];
        $time = $log['time'];
		$status = '';
        $deviceId = $serialNo;

        $stmt->execute();
      }

      return $this->proceed();
      
      } catch (\PDOException $e) {
        echo $e->getMessage();
      }
      
    }

  }

protected function hasSerialNumber()
  {
    $query = $this->request->getQueryParams();

    if($this->request->getMethod() == 'GET' && isset($query['SN'])){
      return $query['SN'];
    }

    return false;
  }

protected function getSerialNumber()
  {
    $query = $this->request->getQueryParams();

    if(isset($query['SN'])){
      return $query['SN'];
    }

    return null;
  }

protected function hasAttlog()
  {
    $query = $this->request->getQueryParams();

    if(
      $this->request->getMethod() == 'POST' 
      && isset($query['table']) 
      && $query['table'] == 'ATTLOG'
    ){
      return true;
    }

    return false;
  }

protected function hasOperlog()
  {
    $query = $this->request->getQueryParams();
    
    // print_r($query);

    if(
      $this->request->getMethod() == 'POST' 
      && isset($query['table']) 
      && $query['table'] == 'OPERLOG'
    ){
      return true;
    }

    return false;
  }

  protected function getDeviceAttLog()
  {
    return $this->request->getBody()->getContents();
  }

  protected function parseAttLog($raw)
  {
    $log = [];

    $rows = explode("\n", trim($raw));

    foreach($rows as $row)
    {
      // split col by tab and whitespace
      $cols = preg_split("/[\t\s]+/", $row);

      array_push($log, [
        'user_id' => $cols[0],
        'date' => $cols[1],
        'time' => $cols[2],
      ]);
    }

    return $log;
  }

  protected function proceed()
  {
    return Response::plaintext("OK");
  }

}