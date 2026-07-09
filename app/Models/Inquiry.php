<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A contact/booking form submission from the landing page.
 *
 * Created by InquiryController::store() after validation passes.
 */
class Inquiry extends Model
{
    /**
     * Fields that may be mass-assigned from the validated form data.
     */
    protected $fillable = [
        'name',
        'phone',
        'service',
        'message',
    ];
}
