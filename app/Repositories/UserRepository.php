<?php

namespace App\Repositories;


use App\Models\User;
//use Prettus\Repository\Eloquent\BaseRepository;
use App\Repositories\BaseRepository;
/**
 * Class UserRepository
 * @package App\Repositories
 * @version December 6, 2020, 6:24 pm UTC
*/

class UserRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
 'name_ar',
    'name_en',
    'email',
    'photo',
    'state',
    'reliability',
    'phone',
    'address',
    'about_me',
    'verification_code',
     'status',
    'password',
    'api_token',
    'device_token',
    'mobile_verified',
    'email_verified',
    'firebase_id',
    'activation_token',
    'email_verified_at',
    'google_id',
    'provider_id',
    'isVerified',
     'is_subscribed',
    'socket_id',
    'online',
    ];

    /**
     * Return searchable fields
     *
     * @return array
     */
    public function getFieldsSearchable()
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model()
    {
        return User::class;
    }
}
