<?php

namespace App\Http\Controllers;

use App\Traits\GetFireBaseModelTrait;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class FirebaseController extends Controller
{
    use GetFireBaseModelTrait;
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function getUsers()
    {
        $users = self::Model('users', false, []);
        return response()->json($users);
    }

    public function getGroups()
    {
        $groups = self::Model('groups', false, []);
        return response()->json($groups);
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
        if (!isset($result['line'])) {
            $groups = self::Model('groups', false, []);
            $data = view('groups.group_list', compact('groups'))->render();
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
        if (!isset($result['line'])) {
            $groups = self::Model('groups', false, []);
            $data = view('groups.group_list', compact('groups'))->render();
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

    public function groupsUsers(Request $request)
    {
        $group = $request->group;
        $groupUser = $group['users'];
        $conditionParams = [];
        $tempParams['column'] = 'id';
        $tempParams['value'] = $groupUser;
        $tempParams['condition'] = 'in';
        $conditionParams[] = $tempParams;
        $users = self::Model('users', true, $conditionParams);
        $data = view('users.groupUserView', compact('users', 'group'))->render();
        $response['success'] = true;
        $response['message'] = 'Group Users list!';
        $response['data'] = $data;
        return response()->json($response);
    }

    public function groupsUserDelete(Request $request)
    {
        $group = json_decode($request->group, true);
        $groupId = $group['id'];
        $group = self::ModelFind("groups", $groupId);
        $group['id'] = $groupId;
        $groupUser = $group['users'];
        $userId = $request->userId;
        $finalUserArray = [];
        foreach ($groupUser as $user) {
            if ($user != $userId) {
                $finalUserArray[] = $user;
            }
        }
        if (sizeof($finalUserArray) < 1) {
            $result = self::ModelDelete("groups", $groupId);
            if (!isset($result['line'])) {
                $groups = self::Model('groups', false, []);
                $data = view('groups.group_list', compact('groups'))->render();
                $response['success'] = true;
                $response['message'] = 'Group deleted successfully!';
                $response['data'] = $data;
                $response['type'] = 'delete';
                return response()->json($response);
            } else {
                $response['success'] = false;
                $response['message'] = 'Error while deleting group';
                $response['data'] = $result;
                return response()->json($response);
            }
        } else {
            $postArray = ['users' => $finalUserArray];
            $result = self::ModelUpdate('groups', $groupId, $postArray);
            if (!isset($result['line'])) {
                $conditionParams = [];
                $tempParams['column'] = 'id';
                $tempParams['value'] = $finalUserArray;
                $tempParams['condition'] = 'in';
                $conditionParams[] = $tempParams;
                $users = self::Model('users', true, $conditionParams);
                $data = view('users.groupUserView', compact('users', 'group'))->render();
                $response['success'] = true;
                $response['message'] = 'User deleted successfully!';
                $response['data'] = $data;
                return response()->json($response);
            } else {
                $response['success'] = false;
                $response['message'] = 'Error while deleting user';
                $response['data'] = $result;
                return response()->json($response);
            }
        }
    }
}
