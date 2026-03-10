<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormUser extends Component
{
    /**
     * Create a new component instance.
     */
    public $userId, $name, $email, $role, $allRoles;
    public function __construct($userId = null, $name = null, $email = null, $role = null, $allRoles = [])
    {
        $this->userId = $userId;
        $this->name = $name;
        $this->email = $email;
        $this->role = $role;
        $this->allRoles = $allRoles;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form-user');
    }
}
