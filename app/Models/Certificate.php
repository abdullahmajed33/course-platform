<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model{
    protected $fillable = ['enrollment_id','certificate_number','issued_at'];
            //convert to object datetime
    protected $casts = ['issued_at' => 'datetime'];

    // Get the enrollment
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }}