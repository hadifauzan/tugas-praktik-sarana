<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'employee_id',
        'attendance_date',
        'check_in_at',
        'check_out_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
            'check_in_at' => 'datetime',
            'check_out_at' => 'datetime',
        ];
    }

    /**
     * Get the employee associated with this attendance record.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Scope attendance records by optional date and site filters.
     */
    public function scopeFilter(Builder $query, ?string $date = null, ?string $site = null): Builder
    {
        return $query
            ->when($date !== null && $date !== '', function (Builder $builder) use ($date): void {
                $builder->whereDate('attendance_date', $date);
            })
            ->when($site !== null && $site !== '', function (Builder $builder) use ($site): void {
                $builder->whereHas('employee', function (Builder $employeeQuery) use ($site): void {
                    $employeeQuery->where('site', $site);
                });
            });
    }
}
