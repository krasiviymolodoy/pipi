<?php
// app/Exceptions/BookingException.php
// Своё исключение для покупки. Нужно, чтобы контроллер ловил только ошибки покупки,
// а не всё подряд — так проще искать баги.

namespace App\Exceptions;

use Exception;

class BookingException extends Exception
{
}