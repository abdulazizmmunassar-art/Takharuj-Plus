<?php

namespace App\Models;

use Eloquent as Model;

/**
 * Class Order
 * @package App\Models
 * @version August 31, 2019, 11:11 am UTC
 *
 * @property \App\Models\User user
 * @property \App\Models\OrderStatus orderStatus
 * @property \App\Models\FoodOrder[] foodOrders
 * @property integer user_id
 * @property integer order_status_id
 * @property double tax
 * @property double delivery_fee
 * @property string id
 * @property string hint
 */
class AppSettings extends Model
{

    public $table = 'settings';
    


    public $fillable = [
        'id',
		'key',
		'value'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
	
    protected $casts = [
        'value' => 'string',
		 'key' => 'string'
		
    ];
    public $timestamps = false;

    /**
     * Validation rules
     *
     * @var array
     */

    /**
     * New Attributes
     *
     * @var array
     */


  
}
