<?php

use App\Rules\ImageMaliciousDetectionRule;
use Carbon\Carbon;
use Illuminate\Contracts\Translation\Translator;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Gif\Exceptions\NotReadableException;
use Intervention\Image\Laravel\Facades\Image;

/**
 * photo role function
 * detect Malicious keywords
 * @return array
 */
function photo_role(): array
{
    return ['sometimes', 'image', 'max:16400', new ImageMaliciousDetectionRule()];
}

/**
 * get ip address function
 * @return mixed|string
 */
function getIPAddress(): mixed
{
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER["REMOTE_ADDR"] ?? '127.0.0.1';
    }
    return $ip;
}

/**
 * to make sure if connection is from apis or not
 * @return bool
 */
function isAPI(): bool
{
    return Request::is('api/*');
}

/**
 * to make sure if connection is from admin or not
 * @return bool
 */
function isAdmin(): bool
{
    return Request::is('admin/*');
}

/**
 * to make sure numbers are in english
 * @param $string
 * @return array|string
 */
function convert_numbers_to_english($string): array|string
{
    $newNumbers = range(0, 9);
    // 1. Persian HTML decimal
    $persianDecimal = array('&#1776;', '&#1777;', '&#1778;', '&#1779;', '&#1780;', '&#1781;', '&#1782;', '&#1783;', '&#1784;', '&#1785;');
    // 2. Arabic HTML decimal
    $arabicDecimal = array('&#1632;', '&#1633;', '&#1634;', '&#1635;', '&#1636;', '&#1637;', '&#1638;', '&#1639;', '&#1640;', '&#1641;');
    // 3. Arabic Numeric
    $arabic = array('٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩');
    // 4. Persian Numeric
    $persian = array('۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹');
    return str_replace(array(...$persianDecimal, ...$arabicDecimal, ...$arabic, ...$persian), array(...$newNumbers, ...$newNumbers, ...$newNumbers, ...$newNumbers), $string);
}

/**
 * default image function
 * @return string
 */
function default_image(): string
{
    return asset("/uploads/placeholder/default_image.png");
}

/**
 * default video function
 * @return string
 */
function default_video(): string
{
    return asset("/uploads/placeholder/default_video.png");
}

/**
 * default audio function
 * @return string
 */
function default_audio(): string
{
    return asset("/uploads/placeholder/default_audio.png");
}

/**
 * Helper function to generate random string code
 * @param int|null $length
 * @return string
 * @throws Exception
 */
function generateRandomString(int|null $length = null): string
{
    $length ??= 4;
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[random_int(0, $charactersLength - 1)];
    }
    return $randomString;
}

/**
 * Helper function to generate random verification code
 * @param int|null $length
 * @return string
 * @throws Exception
 */
function generateRandomVerificationCode(int|null $length = null): string
{
    $length ??= 4;
    $characters = '0123456789';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[random_int(0, $charactersLength - 1)];
    }
    return $randomString;
}

/**
 * Local language is arabic or english
 * @return bool
 */
function isRtl(): bool
{
    return App::getLocale() === 'ar';
}

/**
 * Direction for css flies
 * @param string|null $dot
 * @return string
 */
function direction(string|null $dot = null): string
{
    $dot ??= '';
    if (isRtl()) {
        return 'rtl' . $dot;
    }
    return '';
}

/**
 * Helper function to find  translator words
 * @param $group
 * @param $key
 * @param array|null $placeholder
 * @param null $locale
 * @return array|string|Translator|Application|null
 */
function translation($group, $key, array|null $placeholder = null, $locale = null): array|string|Translator|Application|null
{
    $placeholder ??= [];
    if ($locale === null) {
        $locale = config('app.locale');
    }
    $key = trim($key);
    $word = $group . '.' . $key;
    if (Lang::has($word)) {
        return trans($word, $placeholder, $locale);
    }
    $messages = [
        $word => $key,
    ];
    app('translator')->addLines($messages, $locale);
    $languages = ['ar', 'en'];
    foreach ($languages as $lang) {
        $translation_file = base_path() . '/lang/' . $lang . '/' . $group . '.php';
        $fh = fopen($translation_file, 'rb+');
        $new_key = "  \n  '$key' => '$key',\n];\n";
        fseek($fh, -4, SEEK_END);
        fwrite($fh, $new_key);
        fclose($fh);
    }
    return trans($word, $placeholder, $locale);
}

/**
 * Helper function to find admin translator words
 * @param $key
 * @param array|null $placeholder
 * @param null $locale
 * @return array|string|Translator|Application|null
 */
function admin($key, array|null $placeholder = null, $locale = null): array|string|Translator|Application|null
{
    $placeholder ??= [];
    return translation('admin', $key, $placeholder, $locale);
}

/**
 * Helper function to find api translator words
 * @param $key
 * @param array|null $placeholder
 * @param null $locale
 * @return array|string|Translator|Application|null
 */
function api($key, array|null $placeholder = null, $locale = null): array|string|Translator|Application|null
{
    $placeholder ??= [];
    return translation('api', $key, $placeholder, $locale);
}

/**
 * Helper function to customize (override) pagination method
 * @param $object
 * @return array
 */
function paginate($object): array
{
    return [
        'current_page' => $object->currentPage(),
        'first_page_url' => $object->url(1),
        'from' => $object->firstItem(),
        'last_page' => $object->lastPage(),
        'last_page_url' => $object->url($object->lastPage()),
        'next_page_url' => $object->nextPageUrl(),
        'per_page' => $object->perPage(),
        'prev_page_url' => $object->previousPageUrl(),
        'to' => $object->lastItem(),
        'total' => $object->total(),
    ];
}

/**
 * Helper function to return limit page data
 * @return int|array|string
 */
function currentApiPageSize(): int|array|string
{
    return (int)Request::header('Accept-PageSize', 15);
}

/**
 * Helper function to return language api
 * @return int|array|string
 */
function currentApiLanguage(): int|array|string
{
    return (string)Request::header('Accept-Language', 'en');
}

/**
 * Helper function to return currency api
 * @return int|array|string
 */
function currentApiCurrency(): int|array|string
{
    if (Auth::guard('api')->check()) {
        $currency_id = request()->header('Accept-Currency') ?? Auth::guard('api')->user()->currency_id;
        \App\Models\User::query()->where('id', Auth::guard('api')->user()->id)->update([
            'currency_id' => $currency_id,
        ]);
    } else {
        $currency_id = (int)Request::header('Accept-Currency', 1) ?? 1;
    }
    return $currency_id;
}

/**
 * upload images function
 * @param $name
 * @param $path
 * @param $file
 * @param $ImageName
 * @return false|string
 */
function extracted_image($name, $path, $file, $ImageName): false|string
{
//    $ImageNameWebp = $name . '.webp';
    $FolderName = Carbon::now()->toDateString();
    try {
        $image = Image::read($file->getRealPath())->encodeByExtension($file->getClientOriginalExtension());
        $savedPath = '/uploads/photos/' . $path . '/' . $FolderName . '/' . $ImageName;
        Storage::disk('public')->put($savedPath, $image);
//        uploadImageToCDN($savedPath, $image);
//        $image_webp = Image::read($file->getRealPath())->encodeByExtension('webp');
//        $savedPathWebp = '/uploads/photos/' . $path . '/' . $FolderName . '/' . $ImageNameWebp;
//        Storage::disk('public')->put($savedPathWebp, $image_webp);
//        uploadImageToCDN($savedPathWebp, $image_webp);
        return $savedPath;
    } catch (NotReadableException $e) {
        return false;
    }
}

/**
 * upload image from file
 * @param $file
 * @param string $path
 * @return false|string
 */
function uploadFileImage($file, string $path = ''): false|string
{
    $name = Str::random(16);
    $ImageName = $name . '.' . $file->getClientOriginalExtension();
    return extracted_image($name, $path, $file, $ImageName);

}

/**
 * upload file
 * @param $file
 * @param string $path
 * @return false|string
 */
function uploadFile($file, string $path = ''): false|string
{
    $name = Str::random(16);
    $fileExtension = $file->getClientOriginalExtension();
    $fileName = $name . '.' . $fileExtension;
    $folderName = Carbon::now()->toDateString();
    $savedPath = '/uploads/files/' . $path . '/' . $folderName . '/' . $fileName;
    Storage::disk('public')->putFileAs(
        '/uploads/files/' . $path . '/' . $folderName,
        $file,
        $fileName
    );
//    $savedFolder = '/uploads/files/' . $path . '/' . $folderName;
//    uploadFileToCDN($savedFolder,$file,$fileName);
    return $savedPath;
}

/**
 * upload image to cdn
 * @param $path
 * @param $file
 * @return void
 */
function uploadImageToCDN($path, $file): void
{
    $disk = Storage::disk('cdn');
    $disk->put($path, $file);
}

function uploadFileToCDN($folder, $file, $fileName): void
{
    $disk = Storage::disk('cdn');
    $disk->putFileAs($folder, $file, $fileName);
}

function normalizeArabic($text)
{
    $text = preg_replace('/[ًٌٍَُِّْ]/u', '', $text);
    $text = str_replace(['أ', 'إ', 'آ'], 'ا', $text);
    $text = str_replace('ى', 'ي', $text);
    $text = str_replace('ؤ', 'و', $text);
    $text = str_replace('ئ', 'ي', $text);
    $text = str_replace('ة', 'ه', $text);
    $text = str_replace('ـ', '', $text);
    $text = preg_replace('/[^\p{Arabic}a-zA-Z0-9\s]/u', '', $text);
    return trim($text);
}

