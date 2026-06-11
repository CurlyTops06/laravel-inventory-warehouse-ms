<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// /**
//  * @property int $id
//  * @property string $name
//  * @property string $email
//  * @property Carbon|null $email_verified_at
//  * @property string $password
//  * @property string|null $two_factor_secret
//  * @property string|null $two_factor_recovery_codes
//  * @property Carbon|null $two_factor_confirmed_at
//  * @property string|null $remember_token
//  * @property Carbon|null $created_at
//  * @property Carbon|null $updated_at
//  */
// #[Fillable(['name', 'email', 'password'])]
// #[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'status',
    ];
    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    /**
     * The attributes that should be cast.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }
    // public function auditLogs(): HasMany
    // {
    //     return $this->hasMany(AuditLog::class);
    // }

    public function inventoryTransactions(): HasMany
    {
        return $this->hasMany(
            InventoryTransaction::class,
            'created_by'
        );
    }

    public function stockTransfers(): HasMany
    {
        return $this->hasMany(
            StockTransfer::class,
            'transferred_by'
        );
    }
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
