<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suggestion extends Model
{
    use HasFactory;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'suggestions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'employee_id',
        'suggestion'
    ];

    public function employee()
    {
        return $this->belongsTo(Complainant::class, 'employee_id');
    }

    function getSuggestionDataById($id)
    {
        $suggestionData = Suggestion::where(['id' => $id])->first();
        return $suggestionData;
    }
}
