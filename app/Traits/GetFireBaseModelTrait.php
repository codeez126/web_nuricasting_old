<?php

namespace App\Traits;

use DateTime;
use Exception;

trait GetFireBaseModelTrait
{
    public static function ModelFind($name, $id)
    {
        try {
            $collection = app('firebase.firestore')->database()->collection($name)->document($id)->snapshot()->data();
            return $collection;
        } catch (Exception $e) {
            $response['line'] = $e->getLine();
            $response['message'] = $e->getMessage();
            $response['location'] = "GetFireBaseModelTrait@ModelFind";
            return $response;
        }
    }

    public static function Model($name, $condition, $params)
    {
        try {
            $collection = app('firebase.firestore')->database()->collection($name);
            if ($condition) {
                foreach ($params as $param) {
                    $collection = $collection->where($param['column'], $param['condition'], $param['value']);
                }
            }
            $collection = $collection->documents();
            $model = [];
            foreach ($collection as $data) {
                $tempData = $data->data();
                $tempData['id'] = $data->id();
                $model[] = $tempData;
            }
            return $model;
        } catch (Exception $e) {
            $response['line'] = $e->getLine();
            $response['message'] = $e->getMessage();
            $response['location'] = "GetFireBaseModelTrait@Model";
            return $response;
        }
    }

    public static function ModelCreate($name, $data)
    {
        try {
            $eventRef = app('firebase.firestore')->database()->collection($name)->newDocument();
            $update = [];
            foreach ($data as $key => $value) {
                $update[$key] = $value;
            }
            $update['id'] = $eventRef->id();
            $eventRef->set($update);
            return true;
        } catch (Exception $e) {
            $response['line'] = $e->getLine();
            $response['message'] = $e->getMessage();
            $response['location'] = "GetFireBaseModelTrait@ModelCreate";
            return $response;
        }
    }

    public static function ModelUpdate($name, $id, $data)
    {
        try {
            $collection = app('firebase.firestore')->database()->collection($name)->document($id);
            $update = [];
            foreach ($data as $key => $value) {
                $update[] = ['path' => $key, 'value' => $value];
            }
            $collection->update($update);
            return true;
        } catch (Exception $e) {
            $response['line'] = $e->getLine();
            $response['message'] = $e->getMessage();
            $response['location'] = "GetFireBaseModelTrait@ModelUpdate";
            return $response;
        }
    }

    public static function ModelDelete($name, $id)
    {
        try {
            app('firebase.firestore')->database()->collection($name)->document($id)->delete();
            return true;
        } catch (Exception $e) {
            $response['line'] = $e->getLine();
            $response['message'] = $e->getMessage();
            $response['location'] = "GetFireBaseModelTrait@ModelDelete";
            return $response;
        }
    }
}
