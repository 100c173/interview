<?php

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'    => ['required','string','max:255'],
            'status'   => ['in:pending,done'],
            'user_id'  => ['required'],
            'due_date' =>['nullable','date']
        ];
    }

    protected function prepareForValidation(){
       /* $id =Task::max('id')+1;
        $this->merge([
            'title' => $id . '-' . $this->input('title'),
        ]);*/

        if(! $this->filled('status')){
            $this->merge([
                'status' => 'pending',
            ]);
        }
    }
}
