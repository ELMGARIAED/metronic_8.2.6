<?php

use App\Models\User;
use App\Rules\ImageMaliciousDetectionRule;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Gif\Exceptions\NotReadableException;
use Intervention\Image\Laravel\Facades\Image;
use Random\RandomException;
use App\Models\Log;
use App\Models\Country;
use Illuminate\Support\Facades\Http;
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
 * @return string
 */
function getIPAddress(): string
{
    return request()->ip();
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
 * make sure numbers are in english
 * @param string $string
 * @return string
 */
function convert_numbers_to_english(string $string): string
{
    $newNumbers = range(0, 9);
    $patterns = [
        ['&#1776;', '&#1777;', '&#1778;', '&#1779;', '&#1780;', '&#1781;', '&#1782;', '&#1783;', '&#1784;', '&#1785;'], // Persian HTML decimal
        ['&#1632;', '&#1633;', '&#1634;', '&#1635;', '&#1636;', '&#1637;', '&#1638;', '&#1639;', '&#1640;', '&#1641;'], // Arabic HTML decimal
        ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'], // Arabic Numeric
        ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'] // Persian Numeric
    ];
    foreach ($patterns as $pattern) {
        $string = str_replace($pattern, $newNumbers, $string);
    }
    return $string;
}

/**
 * default image function
 * @return string
 */
function default_image(): string
{
    return asset('/uploads/placeholder/default_image.png');
}

/**
 * default video function
 * @return string
 */
function default_video(): string
{
    return asset('/uploads/placeholder/default_video.png');
}

/**
 * default audio function
 * @return string
 */
function default_audio(): string
{
    return asset('/uploads/placeholder/default_audio.png');
}

/**
 * Generate random string or numeric code.
 * @param int $length
 * @param string $characters
 * @return string
 * @throws RandomException
 */
function generateRandomCode(int $length = 4, string $characters = '0123456789'): string
{
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[random_int(0, $charactersLength - 1)];
    }
    return $randomString;
}

/**
 * Helper function to generate random string code
 * @param int $length
 * @return string
 * @throws RandomException
 */
function generateRandomString(int $length = 4): string
{
    return generateRandomCode($length,'0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ');
}

/**
 * Helper function to generate random verification code
 * @param int $length
 * @return string
 * @throws RandomException
 */
function generateRandomVerificationCode(int $length = 4): string
{
    return generateRandomCode($length,'0123456789');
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
function direction(?string $dot = null): string
{
    return isRtl() ? 'rtl' . ($dot ?? '') : '';
}

/**
 * Write missing key to all translation files for a given group.
 * @param string $group
 * @param string $key
 * @param string|null $defaultValue
 * @return void
 */
function writeMissingTranslation(string $group, string $key, string $defaultValue = null): void
{
    $defaultValue ??= $key;
    $languages = ['en', 'ar'];

    foreach ($languages as $lang) {
        $translationFile = base_path("lang/{$lang}/{$group}.php");

        if (!file_exists($translationFile)) {
            // Create empty group file
            file_put_contents($translationFile, "<?php\n\nreturn [\n];\n");
        }

        $lines = file($translationFile);
        $insertIndex = count($lines) - 1;

        $newLine = "    '{$key}' => '{$defaultValue}',\n";

        // Avoid duplicate entry
        if (!Str::contains(implode('', $lines), "'{$key}' =>")) {
            array_splice($lines, $insertIndex, 0, $newLine);
            file_put_contents($translationFile, implode('', $lines));
        }
    }
}

/**
 * Helper function to find  translator words
 * @param string $group
 * @param string $key
 * @param array $placeholder
 * @param string|null $locale
 * @return string
 */
function translation(string $group, string $key, array $placeholder = [], string|null $locale = null): string
{
    $fullKey = "$group.$key";
    $translated = trans($fullKey, $placeholder, $locale);

    if ($translated === $fullKey) {
        writeMissingTranslation($group, $key);
        return $key;
    }

    return $translated;
}
/**
 * Helper function to find admin translator words
 * @param string $key
 * @param array $placeholder
 * @param string|null $locale
 * @return string
 */
function admin(string $key, array $placeholder = [], string|null $locale = null): string
{
    return translation('admin', $key, $placeholder, $locale);
}

/**
 * Helper function to find api translator words
 * @param string $key
 * @param array $placeholder
 * @param string|null $locale
 * @return string
 */
function api(string $key, array $placeholder = [], string|null $locale = null): string
{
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
 * @return int
 */
function currentApiPageSize(): int
{
    return (int)Request::header('Accept-PageSize', 15);
}

/**
 * Helper function to return language api
 * @return string
 */
function currentApiLanguage(): string
{
    return (string)Request::header('Accept-Language', 'en');
}

/**
 * Helper function to return currency api
 * @return int|string
 */
function currentApiCurrency(): int|string
{
    if (Auth::guard('api')->check()) {
        $user = Auth::guard('api')->user();
        $currency_id = request()->header('Accept-Currency') ?? $user->currency_id;
        User::query()->where('id', $user->id)->update(['currency_id' => $currency_id]);
        return $currency_id;
    }
    return (int)Request::header('Accept-Currency', 1);
}

/**
 * Build structured path for file saving.
 * @param string $type
 * @param string $path
 * @param string $fileName
 * @return string
 */
function buildUploadPath(string $type, string $path, string $fileName): string
{
    $folder = Carbon::now()->toDateString();
    return "/uploads/{$type}/{$path}/{$folder}/{$fileName}";
}

/**
 * upload images function
 * @param string $name
 * @param string $path
 * @param $file
 * @param string $ImageName
 * @return false|string
 */
function extracted_image(string $name, string $path, $file, string $ImageName): false|string
{
    $savedPath = buildUploadPath('photos', $path, $ImageName);
//    $savedPathWebp = buildUploadPath('photos', $path, $name . '.webp');
    $realPath = $file->getRealPath();
    try {
        $image = Image::read($realPath)->encodeByExtension($file->getClientOriginalExtension());
        Storage::disk('public')->put($savedPath, $image);
        uploadImageToCDN($savedPath, $image);
//        $image_webp = Image::read($realPath)->encodeByExtension('webp');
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
    $imageName = "$name." . $file->getClientOriginalExtension();
    return extracted_image($name, $path, $file, $imageName);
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
    $extension = $file->getClientOriginalExtension();
    $fileName = "{$name}.{$extension}";
    $folder = trim("uploads/files/{$path}/" . Carbon::now()->toDateString(), '/');
    $fullPath = "{$folder}/{$fileName}";
    Storage::disk('public')->putFileAs($folder, $file, $fileName);
//    uploadFileToCDN($folder, $file, $fileName);
    return "/{$fullPath}";
}

/**
 * upload image to cdn
 * @param $path
 * @param $file
 * @return void
 */
function uploadImageToCDN($path, $file): void
{
    Storage::disk('cdn')->put($path, $file);
}

/**
 * upload file to cdn
 * @param $folder
 * @param $file
 * @param $fileName
 * @return void
 */
function uploadFileToCDN($folder, $file, $fileName): void
{
    Storage::disk('cdn')->putFileAs($folder, $file, $fileName);
}

/**
 * Normalize Arabic text for search
 * @param $text
 * @return string
 */
function normalizeArabic($text): string
{
    $text = preg_replace('/[ًٌٍَُِّْ]/u', '', $text);
    $text = str_replace(['أ', 'إ', 'آ'], 'ا', $text);
    $text = str_replace(['ى'], 'ي', $text);
    $text = str_replace(['ؤ'], 'و', $text);
    $text = str_replace(['ئ'], 'ي', $text);
    $text = str_replace(['ة'], 'ه', $text);
    $text = str_replace(['ـ'], '', $text);
    $text = preg_replace('/[^\p{Arabic}a-zA-Z0-9\s]/u', '', $text);
    return trim($text);
}

/**
 * Add a new log entry to the database.
 *
 * @param int|string $userId
 * @param array|null $dataBefore
 * @param array|null $dataCurrent
 * @param string $type
 * @param string $modelType
 * @param int|string $modelId
 * @return void
 */
function addLog(int|string $userId, ?array $dataBefore, ?array $dataCurrent, string $type, string $modelType, int|string $modelId): void
{
    $ip = request()->ip();
    $log = Log::query()->create([
        'user_id'      => $userId,
        'data_before'  => $dataBefore ? json_encode($dataBefore, JSON_UNESCAPED_UNICODE) : null,
        'data_current' => $dataCurrent ? json_encode($dataCurrent, JSON_UNESCAPED_UNICODE) : null,
        'type'         => $type,
        'model_type'   => $modelType,
        'model_id'     => $modelId,
        'ip'           => $ip,
    ]);
    try {
        $response = Http::timeout(5)->get("https://ipinfo.io/{$ip}");
        if ($response->successful()) {
            $locationData = $response->object(); // returns stdClass
            $country = Country::query()
                ->where('en_name', $locationData->country)
                ->orWhere('ar_name', $locationData->country)
                ->orWhere('iso_code', $locationData->country)
                ->first();
            $log->update([
                'country_id'   => optional($country)->id,
                'country_code' => $locationData->country ?? null,
                'city'         => $locationData->city ?? null,
                'region'       => $locationData->region ?? null,
            ]);
        }
    } catch (\Throwable $e) {
        // Optionally log the error or report to monitoring service
        // logger()->warning('IP info fetch failed', ['error' => $e->getMessage()]);
    }
}
