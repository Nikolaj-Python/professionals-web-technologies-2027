<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('recipes', function ($user) {
    return true;
});
