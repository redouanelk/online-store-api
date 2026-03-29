<?php

namespace App\Http\Responses;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ApiResponses implements Responsable
{
    protected $status;
    protected $data;
    protected $message;

    public function __construct(int $status , $data, $message)
    {
        $this->status = $status;
        $this->data = $data;
        $this->message = $message;
    }

    public function toResponse($request): \Illuminate\Http\JsonResponse
    {
        $response = [
            "success"=>$this->status >= 200 && $this->status < 300,
        ];
        if($this->message){
            $response["message"] = $this->message;
        }
        if($this->data){
            if ($this->data instanceof ResourceCollection && !($this->data instanceof AnonymousResourceCollection)) {
                $response["data"] = $this->data;
                $response["pagination"] = [
                    'current_page' => $this->data->currentPage(),
                    'nex_page' => $this->data->nextPageUrl(),
                    'prev_page'=> $this->data->previousPageUrl(),
                    'per_page' => $this->data->perPage(),
                    'total_items'=>$this->data->total(),
                    'total_pages' => $this->data->lastPage(),
                ];
            } else {
                $response["data"] = $this->data;
            }
        }

        return response()->json(
            $response,
            $this->status
        );
    }
    public static function data($status,$data,$message){
        return new static($status,$data, $message);
    }

    public static function success($status,$message){
        return new static($status, null,$message);
    }

    public static function error($status,$message){
        return new static($status, null,$message);
    }
}