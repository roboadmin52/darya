<?php

namespace App\Core;

class Validator {
    protected $errors = [];

    public function validate($data, $rules) {
        foreach ($rules as $field => $fieldRules) {
            $rulesArray = explode('|', $fieldRules);
            foreach ($rulesArray as $rule) {
                $params = [];
                if (strpos($rule, ':') !== false) {
                    list($rule, $param) = explode(':', $rule);
                    $params = explode(',', $param);
                }

                $method = 'validate' . str_replace('_', '', ucwords($rule, '_'));
                if (method_exists($this, $method)) {
                    $this->$method($field, $data[$field] ?? null, $params);
                }
            }
        }
        return empty($this->errors);
    }

    public function errors() {
        return $this->errors;
    }

    protected function validateRequired($field, $value) {
        if (is_null($value) || $value === '') {
            $this->errors[$field][] = "The {$field} field is required.";
        }
    }

    protected function validateNumeric($field, $value) {
        if (!is_numeric($value)) {
            $this->errors[$field][] = "The {$field} must be a number.";
        }
    }

    protected function validateMin($field, $value, $params) {
        if (strlen($value) < $params[0]) {
            $this->errors[$field][] = "The {$field} must be at least {$params[0]} characters.";
        }
    }

    protected function validateMax($field, $value, $params) {
        if (strlen($value) > $params[0]) {
            $this->errors[$field][] = "The {$field} may not be greater than {$params[0]} characters.";
        }
    }

    protected function validatePhone($field, $value) {
        if (!preg_match('/^01[0-2,5]{1}[0-9]{8}$/', $value)) {
            $this->errors[$field][] = "The {$field} must be a valid Egyptian phone number.";
        }
    }
}
