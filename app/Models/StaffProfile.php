<?php

namespace App\Models;

use App\Enums\EmploymentStatus;
use App\Enums\StaffProfession;
use Database\Factories\StaffProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'employee_number',
    'full_name',
    'professional_title',
    'profession',
    'license_number',
    'license_expiry_date',
    'address',
    'employment_status',
    'joined_at',
])]
class StaffProfile extends Model
{
    /** @use HasFactory<StaffProfileFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'profession' => StaffProfession::class,
            'employment_status' => EmploymentStatus::class,
            'license_expiry_date' => 'date',
            'joined_at' => 'date',
        ];
    }

    /**
     * Get the user account that owns this staff profile.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
