<?php

namespace App\Http\Controllers;

use App\Traits\GetFireBaseModelTrait;
use DateTime;
use Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class FirebaseController extends Controller
{
    use GetFireBaseModelTrait;
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function getUsers(Request $request)
    {
        $users = self::Model('users', false, []);
        return response()->json($users);
    }

    public function getGroups(Request $request)
    {
        $users = self::Model('groups', false, []);
        return response()->json($users);
    }

    public function createGroup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'group_name' => 'required|string|max:255',
            'users' => 'required',
        ]);
        if ($validator->fails()) {
            return $validator->errors()->messages();
        }
        $groupName = $request->group_name;
        $conditionParams = [];
        $tempParams['column'] = 'name';
        $tempParams['value'] = $groupName;
        $tempParams['condition'] = '=';
        $conditionParams[] = $tempParams;
        $check = self::Model('groups', true, $conditionParams);
        if (sizeof($check) > 0) {
            $response['success'] = false;
            $response['message'] = 'Group Already Exists!';
            $response['data'] = [];
            return response()->json($response);
        }
        $date =  new DateTime(date('Y-m-d H:i:s'));
        $createParams = [
            'users' => $request->users,
            'name'            => $groupName,
            'status'          => 'active',
            'created_at' => $date,
        ];
        $result = self::ModelCreate('groups', $createParams);
        if (!isset($result['success'])) {
            $groups = self::Model('groups', false, []);
            $data = view('groups.group_list',compact('groups'))->render();
            $response['success'] = true;
            $response['message'] = 'Group created successfully!';
            $response['data'] = $data;
            return response()->json($response);
        } else {
            $response['success'] = false;
            $response['message'] = 'Something went wrong';
            $response['data'] = $result;
            return response()->json($response);
        }
    }

    public function deleteGroup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'group_id' => 'required',
        ]);
        if ($validator->fails()) {
            return $validator->errors()->messages();
        }
        $result = self::ModelDelete("groups", $request->group_id);
        if (!isset($result['success'])) {
            $groups = self::Model('groups', false, []);
            $data = view('groups.group_list',compact('groups'))->render();
            $response['success'] = true;
            $response['message'] = 'Group deleted successfully!';
            $response['data'] = $data;
            return response()->json($response);
        } else {
            $response['success'] = false;
            $response['message'] = 'Something went wrong';
            $response['data'] = $result;
            return response()->json($response);
        }
    }
}
