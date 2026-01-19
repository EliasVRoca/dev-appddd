<?php

namespace Src\admin\user\infrastructure\validators;

use Illuminate\Foundation\Http\FormRequest;

class CreateUseRequest extends FormRequest
{
  public function authorize()
  {
    return true;
  }

  public function rules()
  {
    return [
      'id' => 'nullable|integer',
      'username' => 'required|max:255|min:3',
      'email' => 'required|email|max:255|min:5',
    ];
  }
}
