<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Contracts\Auth\Access\Gate as GateContract;
use Auth;
use App\Model\M_permission;
use App\Model\M_role;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot(GateContract $gate)
    {
        $this->registerPolicies($gate);
        if(! $this->app->runningInConsole()){



                foreach(M_permission::all() as $permission){

                    //kiem tra xem co quyen hien khong - neu lon hon 0 -> co quyen
                    gate::define($permission->name,function() use ($permission){
                        if($permission->type == 'web'){
                            $role = M_role::where('user_type_id', Auth::user()->user_type_id)->where('permission',$permission->name)->first();
                        }else{
                            $role = M_role::where('user_id', Auth::user()->id)->where('permission',$permission->name)->first();
                        }
                       
                        if($role){
                            return $role->permission;
                        }
                    });
                 }

        }
    }
}
