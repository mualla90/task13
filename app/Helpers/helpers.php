<?php


if(!function_exists('currentUserId')){
    function currentUserId():?int
    {
        return auth()->id();
    }
}
