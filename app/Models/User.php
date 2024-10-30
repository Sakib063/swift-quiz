<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    public const ACTIVE=1;
    public const INACTIVE=2 ;
    public const ACTIVE_LIST=[
        self::ACTIVE=>"Active",
        self::INACTIVE=>"Inactive",
    ];

    public function get_status(){
        return self::ACTIVE_LIST[$this->status];
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    private function prepare_data(Request $request){
        return[
            'name'=>$request->input('name'),
            'username'=>$request->input('username'),
            'phone'=>$request->input('phone'),
            'password'=>bcrypt($request->input('password')),
            'role'=>$request->input('role'),
            'status'=>$request->input('status'),
        ];
    }

    public function create_user(Request $request){
        return self::query()->create($this->prepare_data($request));
    }

    public function update_user(Request $request,User $user){
        $user->update($this->prepare_data($request));
    }

    public function change_password(Request $request,User $user){
        $data=self::query()->find($user);
        dd($data);
    }

    public function delete_user(User $user){
        $user->delete();
    }
}
