<?php

namespace Model;

<<<<<<< HEAD
=======
use Illuminate\Database\Eloquent\Factories\HasFactory;
>>>>>>> 2aa2f000763790b67532bb53af32dcd60c85714c
use Illuminate\Database\Eloquent\Model;
use Src\Auth\IdentityInterface;

class User extends Model implements IdentityInterface
{
<<<<<<< HEAD
    public $timestamps = false;
    // Проверьте, совпадает ли имя таблицы и первичного ключа с вашей БД
    protected $table = 'users';
    protected $primaryKey = 'id';

    // ✅ Добавили 'role' сюда
    protected $fillable = [
        'name',
        'login',
        'password',
        'role'
=======
    use HasFactory;

    public $timestamps = false;
    protected $fillable = [
        'name',
        'login',
        'password'
>>>>>>> 2aa2f000763790b67532bb53af32dcd60c85714c
    ];

    protected static function booted()
    {
        static::created(function ($user) {
            $user->password = md5($user->password);
            $user->save();
        });
    }

<<<<<<< HEAD
=======
    //Выборка пользователя по первичному ключу
>>>>>>> 2aa2f000763790b67532bb53af32dcd60c85714c
    public function findIdentity(int $id)
    {
        return self::where('id', $id)->first();
    }

<<<<<<< HEAD
=======
    //Возврат первичного ключа
>>>>>>> 2aa2f000763790b67532bb53af32dcd60c85714c
    public function getId(): int
    {
        return $this->id;
    }

<<<<<<< HEAD
    public function attemptIdentity(array $credentials)
    {
        return self::where([
            'login' => $credentials['login'],
            'password' => md5($credentials['password'])
        ])->first();
=======
    //Возврат аутентифицированного пользователя
    public function attemptIdentity(array $credentials)
    {
        return self::where(['login' => $credentials['login'],
            'password' => md5($credentials['password'])])->first();
>>>>>>> 2aa2f000763790b67532bb53af32dcd60c85714c
    }
}