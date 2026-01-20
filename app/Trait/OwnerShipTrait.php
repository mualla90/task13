<?php

namespace App\Trait;

trait OwnerShipTrait
{
     public function isOwner(Model $model){
        return auth()->id()===$model->user_id;
    }
}



