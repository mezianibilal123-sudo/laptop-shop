<?php
namespace learning\get_info;

require_once 'conn.php';
use learning\connection\database;


class form_info{

    private string  $user_name;
    private string  $email;
    private string  $password;

    public function __construct(string $name, string $ema, string $pass){
        $this->user_name = $name;
        $this->email = $ema;
        $this->password = $pass;
    }

    public function get_name():string  { return $this->user_name; }

    public function get_email():string  { return $this->email; }

    public function get_pass():string  { return $this->password; }
}
class SignupValidator{
    private string $user_name;
    private string $email;
    private string $password;
    private string $confirmPass;
    private $errors = [];

    public function __construct(string $us, string $ema, string $pass, string $confirm){
        $this->user_name = trim($us);
        $this->email = trim($ema);
        $this->password = $pass;
        $this->confirmPass = $confirm;
    }
    public function validate():bool{
        $this->validname();
        $this->validemail();
        $this->validpassword();

        return empty($this->errors); // if no error ->true else -> fulse
    }
         // name validation 

    private function validname():void{  
        if(empty($this->user_name)){
            $this->errors['user_name'] = 'User name is required';
        }
    }
        // email validation 

    private function validemail():void{
        if(empty($this->email)){
            $this->errors['email'] = 'Email is required';
        }
        elseif(!filter_var($this->email, FILTER_VALIDATE_EMAIL)){
            $this->errors['email'] = 'Invalid email format';
        }
    }

        // password validation 

    private function validpassword():void{
        if(empty($this->password)){
            $this->errors['password'] = 'Password is required';
        }
        if(strlen($this->password) < 8){
            $this->errors['password'] = 'Password must be at least 8 characters long';
        }
        if($this->password !== $this->confirmPass){
            $this->errors['confirmPass'] = 'Passwords do not match';
        }
    }
        // errors management
    public function getErrors():array{
        return $this->errors;
    }

    public function getUsername():string{ return $this->user_name; }

    public function getEmail():string{ return $this->email; }

    public function getPassword():string{ return $this->password; }
}

?>
