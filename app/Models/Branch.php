<?php

namespace App\Models;

use App\Models\BranchTranslation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Branch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'slug',
        'phone',
        'email',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function translations()
    {
        return $this->hasMany(BranchTranslation::class);
    }

    public function users():   BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class);
    }

    public function groups()
    {
        return $this->hasMany(Group::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    // public function enrollments()
    // {
    //     return $this->hasMany(Enrollment::class);
    // }

    // public function paymentTransactions()
    // {
    //     return $this->hasMany(PaymentTransaction::class);
    // }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function forms()
    {
        return $this->hasMany(Form::class);
    }

    // Translation helper methods
    public function getTranslation($field, $language = null)
    {
        $language = $language ?? app()->getLocale() ?? 'ar';

        // ✅ السحر هنا: التحقق مما إذا كانت العلاقة محملة مسبقاً في الذاكرة
        $translationsCollection = $this->relationLoaded('translations') 
            ? $this->translations 
            : $this->translations()->get(); // Fallback في حالة عدم التحميل المسبق

        // البحث في الـ Collection (بدون Query جديد)
        $translation = $translationsCollection->firstWhere(function ($t) use ($field, $language) {
            return $t->field_name === $field && $t->language === $language;
        });

        // Fallback للغة العربية إذا لم توجد ترجمة للغة الحالية
        if (!$translation && $language !== 'ar') {
            $translation = $translationsCollection->firstWhere(function ($t) use ($field) {
                return $t->field_name === $field && $t->language === 'ar';
            });
        }

        return $translation ? $translation->field_value : null;
    }

    public function setTranslation($field, $value, $language = 'ar')
    {
        return $this->translations()->updateOrCreate(
            ['field_name' => $field, 'language' => $language],
            ['field_value' => $value]
        );
    }

    // Accessor methods for common fields
    public function getNameAttribute()
    {
        return $this->getTranslation('name');
    }

    public function getAddressAttribute()
    {
        return $this->getTranslation('address');
    }

}
