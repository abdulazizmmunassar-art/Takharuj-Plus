<?php

use Illuminate\Support\Facades\App;
use InfyOm\Generator\Common\GeneratorField;
use InfyOm\Generator\Utils\GeneratorFieldsInputUtil;
use InfyOm\Generator\Utils\HTMLFieldGenerator;
use Symfony\Component\Debug\Exception\FatalThrowableError;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Twilio\Rest\Client;
use Haruncpi\LaravelIdGenerator\IdGenerator;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

/**
 * @param $bytes
 * @param int $precision
 * @return string
 */
function matchRoute($request)
{
    $permission = $request->route()->getName();

    if ($permission == 'adminHome' && auth()->user()->hasRole(['doctor', 'consultant'])) {

        return redirect('/doctor');
    } elseif ($permission == 'doctorHome' && !auth()->user()->hasRole(['doctor', 'consultant'])) {
        return redirect('/');
    }
    if ($this->match($request->route()) && auth()->user()->canNot($permission)) {

        throw new UnauthorizedException(403, trans('auth.permission') . ' <b>' . $permission . '</b>');
    }
}

function formatedSize($bytes, $precision = 1)
{
    $units = array('B', 'KB', 'MB', 'GB', 'TB');

    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);

    $bytes /= pow(1024, $pow);

    return round($bytes, $precision) . ' ' . $units[$pow];
}

function getMediaColumn($mediaModel, $mediaCollectionName = '', $extraClass = '', $mediaThumbnail = 'icon')
{
    if ($mediaModel->hasMedia($mediaCollectionName)) {
        return "<img class='" . $extraClass . "' style='width:50px' src='" . $mediaModel->getFirstMediaUrl($mediaCollectionName, $mediaThumbnail) . "' alt='" . $mediaModel->getFirstMedia($mediaCollectionName)->name . "'>";
    }
    return '';
}

/**
 * @param $modelObject
 * @param string $attributeName
 * @return null|string|string[]
 */

function getDateColumn($modelObject, $attributeName = 'updated_at')
{
    if (setting('is_human_date_format', false)) {
        $html = '<p data-toggle="tooltip" data-placement="bottom" title="${date}">${dateHuman}</p>';
    } else {
        $html = '<p data-toggle="tooltip" data-placement="bottom" title="${dateHuman}">${date}</p>';
    }
    if (!isset($modelObject[$attributeName])) {
        return '';
    }
    $dateObj = new Carbon\Carbon($modelObject[$attributeName]);
    $replace = preg_replace('/\$\{date\}/', $dateObj->format(setting('date_format', 'l jS F Y (h:i:s)')), $html);
    $replace = preg_replace('/\$\{dateHuman\}/', $dateObj->diffForHumans(), $replace);
    return $replace;
}

function getFormatDateTime($attributeName)
{


    $html = '<p data-toggle="tooltip" data-placement="bottom" title="${date}">${dateHuman}</p>';
    $dateObj = new Carbon\Carbon($attributeName);
    $replace = preg_replace('/\$\{date\}/', $dateObj->format('l jS F Y (h:i:s)'), $html);
    $ppp = preg_replace('/\$\{dateHuman\}/', $dateObj->diffForHumans(), $replace);

    return $ppp;
    // if (setting('is_human_date_format', false)) {
    //     $html = '<p data-toggle="tooltip" data-placement="bottom" title="${date}">${dateHuman}</p>';
    // } else {
    //     $html = '<p data-toggle="tooltip" data-placement="bottom" title="${dateHuman}">${date}</p>';
    // }
    // if (!isset($modelObject[$attributeName])) {
    //     return '';
    // }
    // $dateObj = new Carbon\Carbon($modelObject[$attributeName]);
    // $replace = preg_replace('/\$\{date\}/', $dateObj->format(setting('date_format', 'l jS F Y (h:i:s)')), $html);
    // $replace = preg_replace('/\$\{dateHuman\}/', $dateObj->diffForHumans(), $replace);
    // return $replace;
}
/**
 * [dateFormat description]
 * @param  [type] $value    [any number]
 * @return [type] [formates date according to preferences setting in Admin Panel]
 */
function customFormatDateTime($datetime, $format = 'l, jS F Y')
{

    $dateObj = new Carbon\Carbon($datetime);
    $dateObj->format($format);
    $dates = $dateObj->diffForHumans();
    return $dates;
}

function getFormatDateTimeModel($value)
{
    $StoremTripdate = strtotime($value);
    return date('Y-m-d h:i:s', $StoremTripdate);
}


function getFormatDate($value)
{
    $StoremTripdate = strtotime($value);
    return date('Y-m-d', $StoremTripdate);
}

function getFormatScheduleDate($date, $type = 'date')
{

    switch ($type) {
        case 'date':
            $schedule_date = new \Carbon\Carbon($date);
            return $schedule_date->translatedFormat('l, jS F Y');

            break;

        case 'time':
            $schedule_date = new \Carbon\Carbon($date);
            return $schedule_date->translatedFormat('h:i A');

            break;

        default:
            return $date;
            break;
    }


}



function getPriceColumn($modelObject, $attributeName = 'price')
{

    if ($modelObject[$attributeName] != null && strlen($modelObject[$attributeName]) > 0) {
        $modelObject[$attributeName] = number_format((float) $modelObject[$attributeName], 2, '.', '');
        if (setting('currency_right', false) != false) {
            return $modelObject[$attributeName] . "<span>" . setting('default_currency') . "</span>";
        } else {
            return "<span>" . setting('default_currency') . "</span>" . $modelObject[$attributeName];
        }
    }
    return '-';
}

function getPrice($price = 0)
{
    if (trans('lang.code') == 'ar') {
        return number_format((float) $price, 2, '.', '') . "<span>&nbsp;" . setting('default_currency') . "</span>";
    } else {
        return "<span>" . setting('default_currency') . "</span>&nbsp;" . number_format((float) $price, 2, '.', '');
    }
}
function getFormatTax($tax = 0)
{

    return $tax . ' % ';
    // if (trans('lang.code')=='ar') {
    //     return number_format((float)$price, 2, '.', '') . "<span>&nbsp;" . setting('default_currency') . "</span>";
    // } else {
    //     return "<span>" . setting('default_currency') . "</span>&nbsp;" . number_format((float)$price, 2, '.', '');
    // }
}
/**
 * generate boolean column for datatable
 * @param $column
 * @return string
 */
function getBooleanColumn($column, $attributeName, $reliability = null)
{
    if (isset($column)) {
        if ($reliability != null) {
            if ($column[$attributeName]) {
                return "<span class='badge badge-success'>" . trans('lang.yes') . "</span>";
            } else {
                return "<span class='badge badge-danger'>" . trans('lang.no') . "</span>";
            }
        }
        if ($column[$attributeName]) {
            // return "<span class='badge badge-success'>" . trans('lang.yes') . "</span>";
            if ($column[$attributeName] == 'Yes') {
                return "<span class='badge badge-success'>" . trans('lang.active') . "</span>";
            } else if ($column[$attributeName] == 'No') {
                return "<span class='badge badge-danger'>" . trans('lang.inactive') . "</span>";
            }
            return "<span class='badge badge-success'>" . trans('lang.active') . "</span>";
        } else {
            // return "<span class='badge badge-danger'>" . trans('lang.no') . "</span>";
            return "<span class='badge badge-danger'>" . trans('lang.inactive') . "</span>";
        }
    }
}

/**
 * generate boolean column for datatable
 * @param $column
 * @return string
 */
function getAttributeTrans($attributeName)
{

    return "<span class='chip chip-text'>" . trans('lang.' . $attributeName) . "</span> ";


}
/**
 * generate boolean column for datatable
 * @param $column
 * @return string
 */
function getViewAttributeInChip($attributeName)
{

    return "<span class='chip chip-text'>" . $attributeName . "</span> ";


}
function getViewPrcient($attributeName)
{

    return $attributeName . " % ";


}
/**
 * generate boolean column for datatable
 * @param $column
 * @return string
 */
function getStatusTrans($attributeName, $value = 'Active')
{

    if ($attributeName == $value) {
        return "<span class='badge badge-success'>" . trans('lang.active') . "</span>";
    } else {
        return "<span class='badge badge-danger'>" . trans('lang.notActive') . "</span>";
    }

}
function getStatusBoolean($attributeName)
{

    if ($attributeName) {
        return "<span class='badge badge-success'>" . trans('lang.active') . "</span>";
    } else {
        return "<span class='badge badge-danger'>" . trans('lang.notActive') . "</span>";
    }

}
function ViewStatusWithTrans($attributeName, $value = 'Active')
{

    if ($attributeName == $value) {
        return "<span class='badge badge-success'>" . trans('lang.' . $attributeName) . "</span>";
    } else {
        return "<span class='badge badge-danger'>" . trans('lang.' . $attributeName) . "</span>";
    }

}

function getTransDiscounType($value)
{

    if ($value == 'amount') {
        return "<span class='badge badge-success'>" . trans('lang.discount_type_amount') . "</span>";
    } else {
        return "<span class='badge badge-info'>" . trans('lang.percent') . "</span>";
    }

}

function getBenefitTypeTrans($value)
{

    if ($value == 'direct') {
        return "<span class='badge badge-success'>" . trans('lang.benefit_type_direct') . "</span>";
    } else {
        return "<span class='badge badge-info'>" . trans('lang.benefit_type_message') . "</span>";
    }

}
function getPatientRelationTrans($value)
{

    //'pending','active','online','completed','rejected','canceled'
    return "<span class='badge badge-success'>" . trans('lang.' . $value) . "</span>";
    // if ($value=='direct') {
    //     return "<span class='badge badge-success'>" . trans('lang.benefit_type_direct') . "</span>";
    // } else {
    //     return "<span class='badge badge-info'>" . trans('lang.benefit_type_message'). "</span>";
    // }

}

function getInvoceStatus($attributeName)
{


    $method = "<span class='badge badge-success'>" . $attributeName . "</span> ";
    switch ($attributeName) {
        case "online":
            $method = "<span class='badge badge-info'>" . trans('lang.online_appointment') . "</span> ";
            break;
        case "pending":
            $method = "<span class='badge badge-info'>" . trans('lang.pending') . "</span> ";
            break;
        case "accepted":
            $method = "<span class='badge badge-info'>" . trans('lang.accepted') . "</span> ";
            break;

        case "completed":
            $method = "<span class='badge badge-danger'>" . trans('lang.complated') . "</span> ";
            break;
        case "rejected":
            $method = "<span class='badge badge-danger'>" . trans('lang.rejected') . "</span> ";
            break;
        case "canceled":
            $method = "<span class='badge badge-danger'>" . trans('lang.canceled') . "</span> ";
            break;

        case "failed":
            $method = "<span class='badge badge-danger'>" . trans('lang.failed') . "</span> ";
            break;

    }

    return $method;

}
/**
 * generate Payment Method column for datatable
 *
 * @param $column
 *
 * @return string
 */
function getPaymentMethod($attributeName)
{


    $method = "<span class='badge badge-success'>" . $attributeName . "</span> ";
    switch ($attributeName) {

        case "cash":
            $method = "<span class='badge badge-info'>" . trans('lang.cach') . "</span> ";
            break;
        case "wallet":
            $method = "<span class='badge badge-info'>" . trans('lang.wallet') . "</span> ";
            break;
        case "paypal":
            $method = "<span class='badge badge-info'>" . trans('lang.paypal') . "</span> ";
            break;
        case "stripe":
            $method = "<span class='badge badge-info'>" . trans('lang.stripe') . "</span> ";
            break;
        case "hyperpay":
            $method = "<span class='badge badge-info'>HyperPay</span> ";
            break;
        case "bank":
            $method = "<span class='badge badge-info'>" . trans('lang.BankTransfer') . "</span> ";
            break;
        case "bank":
            $method = "<span class='badge badge-info'>" . trans('lang.BankTransfer') . "</span> ";
            break;


    }

    return $method;

}
function getPaymentStatus($attributeName)
{


    $method = "<span class='badge badge-success'>" . $attributeName . "</span> ";
    switch ($attributeName) {

        case "pending":
            $method = "<span class='badge badge-info'>" . trans('lang.pending') . "</span> ";
            break;
        case "paid":
            $method = "<span class='badge badge-success'>" . trans('lang.paid') . "</span> ";
            break;
        case "unpaid":
            $method = "<span class='badge badge-danger'>" . trans('lang.unpaid') . "</span> ";
            break;



    }

    return $method;

}
function getGenderTranslation($attributeName)
{


    $method = '';
    switch ($attributeName) {

        case "female":
            $method = "<span class='badge badge-info'>" . trans('lang.female') . "</span> ";
            break;
        case "male":
            $method = "<span class='badge badge-success'>" . trans('lang.male') . "</span> ";
            break;
        case "other":
            $method = "<span class='badge badge-danger'>" . trans('lang.other_gender') . "</span> ";
            break;



    }

    return $method;

}

/**
 * generate order payment column for datatable
 *
 * @param $column
 *
 * @return string
 */


/**
 * @param array $array
 * @param $baseUrl
 * @param string $idAttribute
 * @param string $titleAttribute
 * @return string
 */
function getLinksColumn($array = [], $baseUrl = "", $idAttribute = 'id', $titleAttribute = 'title')
{
    $html = '<a href="${href}" class="">${title}</a>';
    $result = [];
    foreach ($array as $link) {
        $replace = preg_replace('/\$\{href\}/', url($baseUrl, $link[$idAttribute]), $html);
        $replace = preg_replace('/\$\{title\}/', $link[$titleAttribute], $replace);
        $result[] = $replace;
    }
    return implode(', ', $result);
}

/**
 * @param array $array
 * @param $routeName
 * @param string $idAttribute
 * @param string $titleAttribute
 * @return string
 */
function getLinksColumnByRouteName($array = [], $routeName = null, $idAttribute = 'id', $titleAttribute = 'title')
{
    $html = '<a href="${href}" class="">${title}</a>';
    $result = [];
    foreach ($array as $link) {
        if ($routeName !== null) {
            $replace = preg_replace('/\$\{href\}/', route($routeName, $link[$idAttribute]), $html);
            $replace = preg_replace('/\$\{title\}/', $link[$titleAttribute], $replace);
            $result[] = $replace;
        }

    }
    return implode(', ', $result);
}

function getArrayColumn($array = [], $titleAttribute = 'title', $extraClass = '', $separator = ', ')
{
    $result = [];
    foreach ($array as $link) {
        $title = $link[$titleAttribute];
        //        $replace = preg_replace('/\$\{href\}/', url($baseUrl, $link[$idAttribute]), $html);
//        $replace = preg_replace('/\$\{title\}/', $link[$titleAttribute], $replace);
        $html = "<a href='javascript:void(0)'><span class='{$extraClass}'>{$title}</span></a>";
        $result[] = $html;
    }
    return implode($separator, $result);
}

function getEmailColumn($column, $attributeName)
{
    if (isset($column)) {
        if ($column[$attributeName]) {
            return "<a class='btn btn-outline-secondary btn-sm' href='mailto:" . $column[$attributeName] . "'><i class='fa fa-envelope mr-1'></i>" . $column[$attributeName] . "</a>";
        } else {
            return '';
        }
    }
}

/**
 * get available languages on the application
 */
function getAvailableLanguages()
{
    $dir = base_path('resources/lang');
    $languages = array_diff(scandir($dir), array('..', '.'));
    $languages = array_map(function ($value) {
        return ['id' => $value, 'value' => trans('lang.app_setting_' . $value)];
    }, $languages);

    return array_column($languages, 'value', 'id');
}

/**
 * get all languages
 */

function getLanguages($lang = '')
{

    $availableLang = array(
        'ar' => 'العربية ',
        'en' => 'English'

    );
    if ($lang != '') {
        return $availableLang[$lang];

    }

    return $availableLang;


}

function generateCustomField($fields, $fieldsValues = null)
{
    $htmlFields = [];
    $startSeparator = '<div style="flex: 50%;max-width: 50%;padding: 0 4px;" class="column">';
    $endSeparator = '</div>';
    foreach ($fields as $field) {
        $dynamicVars = [
            '$RANDOM_VARIABLE$' => 'var' . time() . rand() . 'ble',
            '$FIELD_NAME$' => $field->name,
            '$DISABLED$' => $field->disabled === true ? '"disabled" => "disabled",' : '',
            '$REQUIRED$' => $field->required === true ? '"required" => "required",' : '',
            '$MODEL_NAME_SNAKE$' => getOnlyClassName($field->custom_field_model),
            '$FIELD_VALUE$' => 'null',
            '$INPUT_ARR_SELECTED$' => '[]',

        ];
        $gf = new GeneratorField();
        if ($fieldsValues) {
            foreach ($fieldsValues as $value) {
                if ($field->id === $value->customField->id) {
                    $dynamicVars['$INPUT_ARR_SELECTED$'] = $value->value ? $value->value : '[]';
                    $dynamicVars['$FIELD_VALUE$'] = '\'' . addslashes($value->value) . '\'';
                    $gf->validations[] = $value->value;
                    continue;
                }
            }
        }

        $gf->htmlType = $field['type'];
        $gf->htmlValues = $field['values'];
        $gf->dbInput = '';
        if ($field['type'] === 'selects') {
            $gf->htmlType = 'select';
            $gf->dbInput = 'hidden,mtm';
        }

        $fieldTemplate = HTMLFieldGenerator::generateCustomFieldHTML($gf, config('infyom.laravel_generator.templates', 'adminlte-templates'));


        if (!empty($fieldTemplate)) {
            foreach ($dynamicVars as $variable => $value) {
                $fieldTemplate = str_replace($variable, $value, $fieldTemplate);
            }
            $htmlFields[] = $fieldTemplate;
        }
        //    dd($fieldTemplate);
    }
    foreach ($htmlFields as $index => $field) {
        if (round(count($htmlFields) / 2) == $index + 1) {
            $htmlFields[$index] = $htmlFields[$index] . "\n" . $endSeparator . "\n" . $startSeparator;
        }
    }
    $htmlFieldsString = implode("\n\n", $htmlFields);
    $htmlFieldsString = $startSeparator . "\n" . $htmlFieldsString . "\n" . $endSeparator;
    // dd($htmlFieldsString);
    $renderedHtml = "";
    try {
        $renderedHtml = render(Blade::compileString($htmlFieldsString));
        //        dd($renderedHtml);
    } catch (FatalThrowableError $e) {
    }
    return $renderedHtml;
}

/**
 * render php code in string give with compiling data
 *
 * @param $__php
 * @param null $__data
 * @return string
 * @throws FatalThrowableError
 */
function render($__php, $__data = null)
{
    $obLevel = ob_get_level();
    ob_start();
    if ($__data) {
        extract($__data, EXTR_SKIP);
    }
    try {
        eval('?' . '>' . $__php);
    } catch (Exception $e) {
        while (ob_get_level() > $obLevel)
            ob_end_clean();
        throw $e;
    } catch (Throwable $e) {
        while (ob_get_level() > $obLevel)
            ob_end_clean();
        throw new FatalThrowableError($e);
    }
    return ob_get_clean();
}

/**
 * get custom field value from custom fields collection given
 * @param null $customFields
 * @param $request
 * @return array
 */
function getCustomFieldsValues($customFields = null, $request = null)
{

    if (!$customFields) {
        return [];
    }
    if (!$request) {
        return [];
    }
    $customFieldsValues = [];
    foreach ($customFields as $cf) {
        $value = $request->input($cf->name);
        $view = $value;
        $fieldType = $cf->type;
        if ($fieldType === 'selects') {
            $view = GeneratorFieldsInputUtil::prepareKeyValueArrFromLabelValueStr($cf->values);
            $view = array_filter($view, function ($v) use ($value) {
                return in_array($v, $value);
            });
            $view = implode(', ', array_flip($view));
            $value = json_encode($value);
        } elseif ($fieldType === 'select' || $fieldType === 'radio') {
            $view = GeneratorFieldsInputUtil::prepareKeyValueArrFromLabelValueStr($cf->values);
            $view = array_flip($view)[$value];
        } elseif ($fieldType === 'boolean') {
            $view = getBooleanColumn(['0' => $view], '0');

        } elseif ($fieldType === 'password') {
            $view = str_repeat('•', strlen($value));
            $value = bcrypt($value);
        } elseif ($fieldType === 'date') {
            $view = getDateColumn(['date' => $view], 'date');
        } elseif ($fieldType === 'email') {
            $view = getEmailColumn(['email' => $view], 'email');
        } elseif ($fieldType === 'textarea') {
            $view = strip_tags($view);
        }


        $customFieldsValues[] = [
            'custom_field_id' => $cf->id,
            'value' => $value,
            'view' => $view
        ];
    }

    return $customFieldsValues;
}


/**
 * convert an array to assoc array using one attribute in the array
 * 0 => [
 *      name => 'The_Name'
 *      title => 'TITLE'
 * ]
 *
 * to
 *
 * The_Name => [
 *      name => 'The_Name'
 *      title => 'TITLE'
 * ]
 */
function convertToAssoc($collection, $key)
{
    $newCollection = [];
    foreach ($collection as $c) {
        $newCollection[$c[$key]] = $c;
    }
    return $newCollection;
}

/**
 * Get class name by giving the full name of th class
 * Ex:
 * $fullClassName = App\Models\UserModel
 * $isSnake = true
 * return
 * user_model
 * $fullClassName = App\Models\UserModel
 * $isSnake = false
 * return
 * UserModel
 * @param $fullClassName
 * @param bool $isSnake
 * @return mixed|string
 */
function getOnlyClassName($fullClassName, $isSnake = true)
{
    $modelNames = preg_split('/\\\\/', $fullClassName);
    if ($isSnake) {
        return snake_case(end($modelNames));
    }
    return end($modelNames);

}

function getModelsClasses(string $dir = null, array $excepts = null)
{
    $dir = app_path('Models');
    //$customFieldModels = getModelsClasses(app_path('Models'));
    if ($excepts === null) {
        $excepts = [
            'App\Models\PasswordReset',
            'App\Models\VerifyPhone',
            'App\Models\Media',
            'App\Models\CustomFieldValue',
        ];
    }
    $customFieldModels = array();
    $cdir = scandir($dir);
    foreach ($cdir as $key => $value) {
        if (!in_array($value, array(".", ".."))) {
            if (is_dir($dir . DIRECTORY_SEPARATOR . $value)) {
                $customFieldModels[$value] = getModelsClasses($dir . DIRECTORY_SEPARATOR . $value);
            } else {
                $fullClassName = "App\\Models\\" . basename($value, '.php');
                if (!in_array($fullClassName, $excepts)) {
                    $customFieldModels[$fullClassName] = trans('lang.' . snake_case(basename($value, '.php')) . '_plural');
                }

            }
        }
    }
    return $customFieldModels;
}

function getFileInfoByUrl($path, $type = null)
{
    $ch = curl_init($path);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_HEADER, TRUE);
    curl_setopt($ch, CURLOPT_NOBODY, TRUE);

    $data = curl_exec($ch);

    $size = curl_getinfo($ch, CURLINFO_CONTENT_LENGTH_DOWNLOAD);
    $typefile = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);

    curl_close($ch);
    //return json_encode($data);
    if ($type == null) {

        return $size;
    }

    return $typefile;

}

function getMockFile($path)
{

    $filepath = FilterImagePath($path);
    if (file_exists($filepath)) {
        $filepath = FilterImage($path);
        $pathinfo = pathinfo($filepath);
        $mockfile['name'] = $pathinfo['basename'];
        $mockfile['type'] = getFileInfoByUrl($filepath, 'type');
        $mockfile['size'] = getFileInfoByUrl($filepath);
        // return  $mockfile;
        return json_encode($mockfile);
    }



    //return $data;
    return '';

}
function getNeededArray($delimiter = '|', $string = '', $input = [])
{
    $array = explode($delimiter, $string, 2);
    if (count($array) === 1) {
        return [$array[0] => $input];
    } else {
        return [$array[0] => getNeededArray($delimiter, $array[1], $input)];
    }
}

function getLocaleLang()
{
    if (session()->has('locale')) {
        return session()->get('locale');
    }


    return 'ar';

}

if (!function_exists('assetPath')) {
    /**
     * Generate an asset path for the application.
     *
     * @param  string  $path
     * @param  bool|null  $secure
     * @return string
     */
    function assetPath($path, $secure = null)
    {

        $BaseUrl = config('app.assetPath');
        //        if ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == "on")) {
        //            $BaseUrl= "https://". @$_SERVER['HTTP_HOST'];

        //        }else{
        //          $BaseUrl= "http://". @$_SERVER['HTTP_HOST'];

        //         }
        //         if ($_SERVER['HTTP_HOST']=='localhost') {
        //           $BaseUrl.="/ojos/";
        //         }
        // $BaseUrl.="public/";

        return asset($BaseUrl . trim($path, '/'), $secure);
        // return app('url')->asset($path.'/asset', $secure);
        //  return app('url')->asset($path, $secure);
    }


}
function IsLive()
{

    if (@$_SERVER['HTTP_HOST'] != 'localhost' && @$_SERVER['HTTP_HOST'] == '127.0.0.1') {
        return true;
    }

    return false;

}

if (!function_exists('send_sms')) {
    /**
     * Send the OTP to a phone number with country code
     *
     * @param $data
     *
     * @return string
     */
    function send_sms($data)
    {

        $twilio_sid = env('TWILIO_SID');
        $token = env('TWILIO_TOKEN');
        $twilio_verify_sid = env('TWILIO_VERIFY_SID');
        $token = '';
        $twilio_sid = '';
        $twilio_verify_sid = '';

        $mobile = $data['mobile'];
        $newotp = isset($data['otp']) ? $data['otp'] : rand(100000, 999999);
        $message = 'Your OTP is : ' . $newotp;
        $twilio = new Client($twilio_sid, $token);
        $verification = $twilio->verify->v2->services($twilio_verify_sid)
            ->verifications
            ->create($mobile, 'sms');


        // $verification = $twilio->messages
        //         ->create($mobile, // to
        //                  ["body" =>$message, "from" => "+967345092508"]
        //         );
        \Log::info($verification);
        return $verification;

    }
}

if (!function_exists('send_sms_twilio')) {
    /**
     * Send the OTP to a phone number with country code
     *
     * @param $data
     *
     * @return string
     */
    function send_sms_twilio($data)
    {
        $phone = $data['mobile'];
        $newotp = isset($data['otp']) ? $data['otp'] : rand(100000, 999999);
        $message = 'Your OTP is : ' . $newotp;
        try {
            $msg = Twilio::message($phone, $message);
            \Log::info($msg);
            return $msg->error_message;
        } catch (\Services_Twilio_RestException $e) {
            return $e->getMessage();
        }
    }
}


if (!function_exists('send_sms_type')) {
    /**
     * Send the OTP to a phone number with country code
     *
     * @param $data
     *
     * @return string
     */
    function send_sms_type($data)
    {



        //   $contents = file_get_contents($url);
    }
}

if (!function_exists('curl')) {
    /**
     * get the http request of a url
     *
     * @param  URL    $url
     * @return array
     */
    function curl($url)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $return = curl_exec($ch);
        curl_close($ch);
        return $return;
    }
}

if (!function_exists('UpdateImagePath')) {
    /**
     * Generate an asset path for the application.
     *
     * @param  string  $path
     * @param  bool|null  $secure
     * @return string
     */
    function UpdateImagePath($collection, $field, $type = null)
    {
        if (is_object($collection)) {
            $collection = $collection->toArray();
        }
        if ($type == null) {
            if (count((array) $collection) > 0) {

                $collection[$field] = FilterImage($collection[$field]);
            }

            return $collection;

        } else {

            if (count((array) $collection) > 0) {
                foreach ($collection as $key => $row) {
                    $collection[$key][$field] = FilterImage($row[$field]);
                }
            }
            return $collection;
        }


    }


}

if (!function_exists('unsetElemntFromList')) {
    /**
     * Generate an asset path for the application.
     *
     * @param  string  $path
     * @param  bool|null  $secure
     * @return string
     */
    function unsetElemntFromList($collection, $field, $type = null)
    {
        if (is_object($collection)) {
            $collection = $collection->toArray();
        }
        if ($type == null) {
            if (count((array) $collection) > 0) {

                unset($collection[$field]);
            }

            return $collection;

        } else {

            if (count((array) $collection) > 0) {
                foreach ($collection as $key => $row) {

                    unset($collection[$key][$field]);

                }
            }
            return $collection;
        }


    }


}
if (!function_exists('unsetElemntFromListInner')) {
    /**
     * Generate an asset path for the application.
     *
     * @param  string  $path
     * @param  bool|null  $secure
     * @return string
     */
    function unsetElemntFromListInner($collection, $Parent, $field)
    {
        if (is_object($collection)) {
            $collection = $collection->toArray();
        }
        if (count((array) $collection) > 0) {
            foreach ($collection as $key => $row) {

                $collection[$key][$Parent] = unsetElemntFromList($collection[$key][$Parent], $field);



            }
        }
        return $collection;


    }


}


if (!function_exists('GetOnlyCollumn')) {
    /**
     * Generate an asset path for the application.
     *
     * @param  string  $path
     * @param  bool|null  $secure
     * @return string
     */
    function GetOnlyCollumn($collection, $Parent, $ListFileld, $type_list = null)
    {
        if (is_object($collection)) {
            $collection = $collection->toArray();
        }


        if (count((array) $collection) > 0) {

            if ($type_list == null) {

                foreach ($collection as $key => $row) {

                    $collection[$key][$Parent] = array_intersect_key(
                        $collection[$key][$Parent],
                        $ListFileld
                    );

                }


            } else {

                $collection[$Parent] = array_intersect_key(
                    $collection[$Parent],
                    $ListFileld
                );


            }



        }

        return $collection;


    }


}
function FilterOnlyCollumn($collection, $ListFileld, $type = null)
{

    if (is_object($collection)) {
        $collection = $collection->toArray();
    }
    if ($type == null) {
        if (count((array) $collection) > 0) {
            foreach ($collection as $key => $value) {
                if (in_array($collection[$key], $ListFileld)) {
                    unset($collection[$key]);
                }
            }

        }

        return $collection;

    } else {

        if (count((array) $collection) > 0) {
            foreach ($collection as $key => $row) {

                unset($collection[$key][$field]);

            }
        }
        return $collection;
    }


}

if (!function_exists('RemoveStripTag')) {
    /**
     * Generate an asset path for the application.
     *
     * @param  string  $path
     * @param  bool|null  $secure
     * @return string
     */
    function RemoveStripTag($collection, $field, $type = null)
    {
        if (is_object($collection)) {
            $collection = $collection->toArray();
        }
        if ($type == null) {
            if (count((array) $collection) > 0) {

                $collection[$field] = strip_tags($collection[$field]);
            }

            return $collection;

        } else {

            if (count((array) $collection) > 0) {
                foreach ($collection as $key => $row) {
                    $collection[$key][$field] = strip_tags($row[$field]);
                }
            }
            return $collection;
        }


    }


}

function getTransaltionColumn($collection, $field, $type = null)
{
    if (is_object($collection)) {
        $collection = $collection->toArray();
    }
    if ($type == null) {
        if (count((array) $collection) > 0) {

            $collection[$field] = trans('lang.' . $collection[$field]);
        }

        return $collection;

    } else {

        if (count((array) $collection) > 0) {
            foreach ($collection as $key => $row) {
                $collection[$key][$field] = trans('lang.' . $row[$field]);
            }
        }
        return $collection;
    }


}

function getMediaDataTable($Image, $type = 'table')
{

    //
    $path = FilterImage($Image);

    $style = "";
    if ($type == 'table') {
        $style = "style='width:50px'";
    }
    return '<a  href="' . $path . '" class="fancybox _class_fancybox"  ' . $style . '><img src="' . $path . '" class="img-responsive" ' . $style . '></a>';


}
function getMediaView($Image)
{

    //
    $path = FilterImage($Image);

    return '<a  href="' . $path . '" class="fancybox _class_fancybox"><img src="' . $path . '" class="img-responsive groupMediaPhoto "></a>';


}
function FilterImageInFront($Image)
{
    return preg_replace("/.*\/uploads\//", "uploads/", $Image);
}
function FilterImage($Image)
{
    //
    $assetPath = config('app.assetPath');
    return asset(preg_replace("/.*\/uploads\//", "uploads/", $Image));
}
function FilterImagePath($Image)
{
    return preg_replace("/.*\/uploads\//", "uploads/", $Image);
}
function FilterImage1($Image)
{
    return preg_replace("/.*\/uploads\//", "../uploads/", $Image);
}
function FilterImageVistor($Image)
{
    return preg_replace("/.*\/uploads\//", "../uploads/", $Image);
}
function FilterImageCpanel($Image)
{
    return preg_replace("/.*\/uploads\//", "../../uploads/", $Image);
}
function ImageGallryArray($Gallary)
{

    $output = array();

    $gellary1 = str_replace('["', "", $Gallary);
    $gellary2 = str_replace('"]', "", $gellary1);
    $gellary3 = str_replace('"', "", $gellary2);
    if ($gellary3 != "") {
        $sgallary = explode(",", $gellary3);
        if (count($sgallary) > 1) {
            foreach ($sgallary as $key => $value) {

                if ($value != "") {

                    $ccsG1 = preg_replace("/.*\/uploads\//", "uploads/", $value);
                    $index['Gallary'] = $ccsG1;
                    array_push($output, $index);


                }
            }
        }
    }



    // print_r($output);
    return $output;

}


function random($length = 5, $chars = '')
{


    $ALPHA_CAP = "ABCDEFGHJKLMNPQRSTUVWXYZ";
    $ALPHA_SMALL = "abcdefghjklmnpqrstuvwxyz";
    $NUMERIC = 123456789;
    $sChars = (empty($chars)) ? $ALPHA_CAP . $NUMERIC : $chars;
    $aSplit = str_split($sChars, 1);
    $serial = '';

    for ($i = 0; $i < $length; $i++)
        $serial .= $aSplit[mt_rand(0, strlen($sChars) - 1)];

    return $serial;
}


function getPluckModelName($Model, $translatef, $fieldname = 'name')
{
    $prefex = array('' => __("lang.select"));
    try {
        $prefexModel = "App\Models";

        // $list=$prefexModel.$Model;
        $prefex = array(0 => __("lang.select") . '&nbsp;' . __("lang." . $translatef));
        $list = $prefex + $Model::pluck($fieldname, 'id')->toArray();


        return $list;
    } catch (\ModelNotFoundException $e) {
        return $prefex;
    } catch (\Exception $e) {
        return $prefex;
    }



}
function getPluckDataTableModelName($Model, $translatef, $fieldname = 'name')
{
    $prefex = array('' => __("lang.select"));
    try {
        $prefexModel = "App\Models";

        // $list=$prefexModel.$Model;
        $prefex = array('' => __("lang.select") . '&nbsp;' . __("lang." . $translatef));
        $list = $prefex + $Model::pluck($fieldname, 'id')->toArray();


        return $list;
    } catch (\ModelNotFoundException $e) {
        return $prefex;
    } catch (\Exception $e) {
        return $prefex;
    }



}
function getPluckModelName2($Model, $fieldname = 'name')
{
    $prefex = array('' => __("lang.select"));
    try {
        $prefexModel = "App\Models";

        // $list=$prefexModel.$Model;
        //  $prefex=array(0=>__("lang.select").'&nbsp;'.__("lang.".$translatef));
        $list = $Model::pluck($fieldname, 'id')->toArray();


        return $list;
    } catch (\ModelNotFoundException $e) {
        return $prefex;
    } catch (\Exception $e) {
        return $prefex;
    }



}
function GetRouteLIstResurce()
{
    $listRoute = array('index', 'create', 'edit', 'show', 'update', 'store', 'destroy', 'export', 'print');

    return $listRoute;
}
function getPluckRouteList()
{
    $prefex = array('' => __("lang.select"));
    try {
        $listRoute = array("" => "", 'index' => trans('crud.index'), 'create' => trans('crud.create'), 'edit' => trans('crud.edit'), 'show' => trans('crud.show'), 'update' => trans('crud.update'), 'store' => trans('crud.store'), 'destroy' => trans('crud.destroy'), 'export' => trans('crud.export'), 'print' => trans('crud.print'));


        return $listRoute;
    } catch (\ModelNotFoundException $e) {
        return $prefex;
    } catch (\Exception $e) {
        return $prefex;
    }



}
function getPluckCountry($id = 0)
{
    $prefex = array('' => __("lang.select"));
    try {
        $prefexModel = "App\Models";

        // $list=$prefexModel.$Model;
        if ($id > 0 && $id != null) {
            $prefex = array(0 => __("lang.select") . ' ' . __("lang.country"));
            $list = $prefex + \App\Models\Country::where('status', 1)->select('name_' . app()->getLocale(), 'id')->find($id)->toArray();
        } else {
            $prefex = array(0 => __("lang.select") . ' ' . __("lang.country"));
            $list = $prefex + \App\Models\Country::where('status', 1)->pluck('name_' . app()->getLocale(), 'id')->toArray();
        }



        return $list;
    } catch (\ModelNotFoundException $e) {
        return $prefex;
    } catch (\Exception $e) {
        return $prefex;
    }



}

function getPluckFlagCountry($id = 0)
{
    $prefex = array('' => __("lang.select"));
    try {
        $prefexModel = "App\Models";
        $list = array();
        // $list=$prefexModel.$Model;
        $prefex = array(0 => __("lang.select") . ' ' . __("lang.country"));
        $countreis = \App\Models\Country::where('status', 1)->select('tel', 'code', 'id')->orderBy('tel')->get(); //->pluck('tel', 'id')->toArray();

        foreach ($countreis as $key => $Item) {
            $name = strtolower($Item->code) . '.svg';
            $list[$Item->id] = '<img src="' . static_asset('fonts/flag-icon-css/flags/1x1/' . $name) . '" width="10px">  +' . $Item->tel;

        }


        return $list;
    } catch (\ModelNotFoundException $e) {
        return $prefex;
    } catch (\Exception $e) {
        return $prefex;
    }



}
function getPluckCities()
{
    $prefex = array('' => __("lang.select"));
    try {
        $prefexModel = "App\Models";

        // $list=$prefexModel.$Model;
        $prefex = array(0 => __("lang.select") . '&nbsp;' . __("lang.city"));
        $list = $prefex + \App\Models\City::where('status', 1)->pluck('name_' . app()->getLocale(), 'id')->toArray();


        return $list;
    } catch (\ModelNotFoundException $e) {
        return $prefex;
    } catch (\Exception $e) {
        return $prefex;
    }



}
function getDefualteCurrency()
{



    $default_currency = setting()->get('system_default_currency');
    $Currency = \App\Models\Currency::where('status', 1)->find($default_currency);

    return $Currency;


}
function getPluckCurrencies()
{
    $prefex = array('' => __("lang.select"));
    try {
        $prefexModel = "App\Models";

        // $list=$prefexModel.$Model;
        $prefex = array('' => __("lang.select") . '&nbsp;' . __("lang.account_guide_currency_id"));
        $list = $prefex + \App\Models\Currency::where('status', 1)->pluck('name', 'id')->toArray();


        return $list;
    } catch (\ModelNotFoundException $e) {
        return $prefex;
    } catch (\Exception $e) {
        return $prefex;
    }



}

function getPluckUsers($role = [])
{
    $prefex = array('' => __("lang.select"));
    try {
        $prefexModel = "App\Models";

        // $list=$prefexModel.$Model;
        $prefex = array('' => __("lang.select") . '&nbsp;' . __("lang.user"));
        if (!empty($role)) {
            $list = $prefex + \App\Models\User::where('status', 'accepted')
                ->whereHas("roles", function ($q) {
                    $q->whereIn("name", $role);

                })->pluck('name', 'id')->toArray();
        } else {
            $list = $prefex + \App\Models\User::where('status', 'accepted')->pluck('name', 'id')->toArray();
        }



        return $list;
    } catch (\ModelNotFoundException $e) {
        return $prefex;
    } catch (\Exception $e) {
        return $prefex;
    }



}

function getPluckPages()
{
    $prefex = array('' => __("lang.select"));
    try {
        $prefexModel = "App\Models";

        // $list=$prefexModel.$Model;
        $prefex = array('' => __("lang.select") . '&nbsp;' . __("lang.routelist"));
        $list = $prefex + \App\Models\Page::pluck('title_' . app()->getLocale(), 'id')->toArray();


        return $list;
    } catch (\ModelNotFoundException $e) {
        return $prefex;
    } catch (\Exception $e) {
        return $prefex;
    }



}
function getPluckRoles()
{
    $prefex = array('' => __("lang.select"));
    try {
        $prefexModel = "App\Models";

        // $list=$prefexModel.$Model;
        $prefex = array(0 => __("lang.select") . '&nbsp;' . __("lang.role_plural"));
        $list = $prefex + \Spatie\Permission\Models\Role::pluck('title', 'id')->toArray();


        return $list;
    } catch (\ModelNotFoundException $e) {
        return $prefex;
    } catch (\Exception $e) {
        return $prefex;
    }



}


function UpdateImagePathObject($collection, $field, $type = null)
{

    if ($type == null) {
        if (count((array) $collection) > 0) {

            $collection->$field = FilterImage($collection->$field);
        }

        return $collection;

    } else {

        if (count((array) $collection) > 0) {
            foreach ($collection as $key => $row) {

                $collection[$key][$field] = FilterImage($row[$field]);
                // $collection[$key][$field]=$collection[$key];
            }
        }
        return $collection;
    }


}

function getPostionSlider($type = null)
{
    $prefex = array('' => __("lang.select") . '&nbsp;' . trans('lang.slide_app_position'));
    $contentlist = $prefex + array(
        1 => trans('lang.Login'),
        2 => trans('lang.registration'),
        3 => trans('lang.home'),
        4 => trans('lang.RequestProject'),

    );
    if ($type == null) {
        return $contentlist;
    } else {

        return $contentlist[$type];
    }
}


/**
 * [unique code
 * @return [void] [unique code for each transaction]
 */
function unique_code()
{
    $length = 13;
    if (function_exists("random_bytes")) {
        $bytes = random_bytes(ceil($length / 2));
    } elseif (function_exists("openssl_random_pseudo_bytes")) {
        $bytes = openssl_random_pseudo_bytes(ceil($length / 2));
    } else {
        throw new \Exception("no cryptographically secure random function available");
    }
    return strtoupper(substr(bin2hex($bytes), 0, $length));
}
/**
 * Undocumented function
 *
 * @param  [type] $host
 * @param  [type] $user
 * @param  [type] $pass
 * @param  [type] $name
 * @param  string $tables
 * @return void
 */
function backup_tables($host, $user, $pass, $name, $tables = '*')
{
    try {
        $con = mysqli_connect($host, $user, $pass, $name);
    } catch (\Exception $e) {
        print_r($e->getMessage());
    }

    if (mysqli_connect_errno()) {
        $this->one_time_message('danger', "Failed to connect to MySQL: " . mysqli_connect_error());
        return 0;
    }

    if ($tables == '*') {
        $tables = array();
        $result = mysqli_query($con, 'SHOW TABLES');
        while ($row = mysqli_fetch_row($result)) {
            $tables[] = $row[0];
        }
    } else {
        $tables = is_array($tables) ? $tables : explode(',', $tables);
    }

    $return = '';
    foreach ($tables as $table) {
        $result = mysqli_query($con, 'SELECT * FROM ' . $table);
        $num_fields = mysqli_num_fields($result);

        $row2 = mysqli_fetch_row(mysqli_query($con, 'SHOW CREATE TABLE ' . $table));
        $return .= "\n\n" . str_replace("CREATE TABLE", "CREATE TABLE IF NOT EXISTS", $row2[1]) . ";\n\n";

        for ($i = 0; $i < $num_fields; $i++) {
            while ($row = mysqli_fetch_row($result)) {
                $return .= 'INSERT INTO ' . $table . ' VALUES(';
                for ($j = 0; $j < $num_fields; $j++) {
                    $row[$j] = addslashes($row[$j]);
                    $row[$j] = preg_replace("/\n/", "\\n", $row[$j]);
                    if (isset($row[$j])) {
                        $return .= '"' . $row[$j] . '"';
                    } else {
                        $return .= '""';
                    }
                    if ($j < ($num_fields - 1)) {
                        $return .= ',';
                    }
                }
                $return .= ");\n";
            }
        }

        $return .= "\n\n\n";
    }

    $backup_name = date('Y-m-d-His') . '.sql';

    $handle = fopen(storage_path("db-backups") . '/' . $backup_name, 'w+');
    fwrite($handle, $return);
    fclose($handle);

    return $backup_name;
}

function thirtyDaysNameList()
{
    $data = array();
    for ($j = 30; $j > -1; $j--) {
        $data[30 - $j] = date("d M", strtotime("-$j day"));
    }
    return $data;
}

function getLastOneMonthDates()
{
    $data = array();
    for ($j = 30; $j > -1; $j--) {
        $data[30 - $j] = date("d-m", strtotime(" -$j day"));
    }
    return $data;
}

function encryptIt($value)
{
    $encoded = base64_encode(\Illuminate\Support\Facades\Hash::make($value));
    return ($encoded);
}

function formatNumber($num = 0)
{


    $seperator = setting()->get('thousand_separator');
    $decimal_format = setting()->get('decimal_format_amount');


    if ($seperator == '.') {
        $num = number_format($num, $decimal_format, ",", ".");
    } else if ($seperator == ',') {
        $num = number_format($num, $decimal_format, ".", ",");
    }
    return $num;
}
function formatNumberDot($num = 0)
{


    $seperator = ',';
    $decimal_format = 2;


    if ($seperator == '.') {
        $num = number_format($num, $decimal_format, ",", ".");
    } else if ($seperator == ',') {
        $num = number_format($num, $decimal_format, ".", ",");
    }
    return $num;
}
function getLanguagesListAtFooterFrontEnd()
{
    // $languages = App\Models\Language::where(['status' => 'Active'])->get(['short_name', 'name']);
    // return $languages;
}

function getAppStoreLinkFrontEnd()
{
    // $app = App\Models\AppStoreCredentials::where(['has_app_credentials' => 'Yes'])->get(['logo', 'link']);
    // return $app;
}

function getCurrencyRate($from, $to)
{
    // dd($from,$to);

    $url = "https://free.currencyconverterapi.com/api/v6/convert?q=$from" . "_" . "$to&compact=ultra&apiKey=fa6655ff5c936204ceb0";
    // example - https://free.currencyconverterapi.com/api/v6/convert?q=USD_EUR&compact=ultra&apiKey=fa6655ff5c936204ceb0

    $ch = curl_init();
    curl_setopt_array(
        $ch,
        array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
        )
    );
    $result = curl_exec($ch);
    curl_close($ch);
    $variable = $from . "_" . $to;
    return json_decode($result)->$variable;
}

function getfavicon()
{

    $getFaviconSetting = setting()->get('app_logo');
    return $getFaviconSetting;
}
if (!function_exists('backend_folder')) {
    function backend_folder()
    {
        return 'backend';
    }
}
if (!function_exists('backend_dot')) {
    function backend_dot()
    {
        return 'backend.';
    }
}

function timezones()
{

    $timezones = array();
    foreach (timezone_abbreviations_list() as $abbr => $timezone) {
        foreach ($timezone as $val) {
            if (isset($val['timezone_id'])) {
                $group = preg_split('/\//', $val['timezone_id'])[0];
                $timezones[$group][$val['timezone_id']] = $val['timezone_id'];
            }
        }
    }

    return $timezones;
}

if (!function_exists('app_timezone')) {
    function app_timezone()
    {
        return config('app.timezone');
    }
}

if (!function_exists('api_asset')) {
    function api_asset($id)
    {
        if (($asset = \App\Upload::find($id)) != null) {
            return $asset->file_name;
        }
        return "";
    }
}

//return file uploaded via uploader
if (!function_exists('uploaded_asset')) {
    function uploaded_asset($id)
    {
        if (($asset = \App\Upload::find($id)) != null) {
            return my_asset($asset->file_name);
        }
        return null;
    }
}

if (!function_exists('my_asset')) {
    /**
     * Generate an asset path for the application.
     *
     * @param  string  $path
     * @param  bool|null  $secure
     * @return string
     */
    function my_asset($path, $secure = null)
    {
        if (env('FILESYSTEM_DRIVER') == 's3') {
            return Storage::disk('s3')->url($path);
        } else {
            return app('url')->asset('public/' . $path, $secure);
        }
    }
}

if (!function_exists('static_asset')) {
    /**
     * Generate an asset path for the application.
     *
     * @param  string  $path
     * @param  bool|null  $secure
     * @return string
     */
    function static_asset($path, $secure = null)
    {
        return app('url')->asset($path, $secure);
    }
}

if (!function_exists('asset_front')) {
    /**
     * Generate an asset path for the application.
     *
     * @param  string  $path
     * @param  bool|null  $secure
     * @return string
     */
    function asset_front($path, $secure = null)
    {
        return app('url')->asset('frontend/' . $path, $secure);
    }
}

if (!function_exists('isHttps')) {
    function isHttps()
    {
        return !empty($_SERVER['HTTPS']) && ('on' == $_SERVER['HTTPS']);
    }
}

if (!function_exists('getBaseURL')) {
    function getBaseURL()
    {
        $root = (isHttps() ? "https://" : "http://") . $_SERVER['HTTP_HOST'];
        $root .= str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']);

        return $root;
    }
}


if (!function_exists('getFileBaseURL')) {
    function getFileBaseURL()
    {
        if (env('FILESYSTEM_DRIVER') == 's3') {
            return env('AWS_URL') . '/';
        } else {
            return getBaseURL() . 'public/';
        }
    }
}


if (!function_exists('isUnique')) {
    /**
     * Generate an asset path for the application.
     *
     * @param  string  $path
     * @param  bool|null  $secure
     * @return string
     */
    function isUnique($email)
    {
        $user = \App\Models\User::where('email', $email)->first();

        if ($user == null) {
            return '1'; // $user = null means we did not get any match with the email provided by the user inside the database
        } else {
            return '0';
        }
    }
}
function remove_invalid_charcaters($str)
{
    $str = str_ireplace(array("\\"), '', $str);
    return str_ireplace(array('"'), '\"', $str);
}


if (!function_exists('renderStarRating')) {
    function renderStarRating($rating, $maxRating = 5)
    {
        $fullStar = "<i class = 'las la-star active'></i>";
        $halfStar = "<i class = 'las la-star half'></i>";
        $emptyStar = "<i class = 'las la-star'></i>";
        $rating = $rating <= $maxRating ? $rating : $maxRating;

        $fullStarCount = (int) $rating;
        $halfStarCount = ceil($rating) - $fullStarCount;
        $emptyStarCount = $maxRating - $fullStarCount - $halfStarCount;

        $html = str_repeat($fullStar, $fullStarCount);
        $html .= str_repeat($halfStar, $halfStarCount);
        $html .= str_repeat($emptyStar, $emptyStarCount);
        echo $html;
    }
}

//highlights the selected navigation on admin panel
if (!function_exists('areActiveRoutes')) {
    function areActiveRoutes(array $routes, $output = "active")
    {
        foreach ($routes as $route) {
            if (Route::currentRouteName() == $route)
                return $output;
        }

    }
}
//highlights the selected navigation on frontend
if (!function_exists('areActiveRoutesHome')) {
    function areActiveRoutesHome(array $routes, $output = "active")
    {
        foreach ($routes as $route) {
            if (Route::currentRouteName() == $route)
                return $output;
        }

    }
}

//highlights the selected navigation on frontend
if (!function_exists('default_language')) {
    function default_language()
    {
        return env("DEFAULT_LANGUAGE");
    }
}


//highlights the selected navigation on admin panel
if (!function_exists('sendSMS')) {
    function sendSMS($to, $from, $text)
    {
        if (OtpConfiguration::where('type', 'nexmo')->first()->value == 1) {
            $api_key = env("NEXMO_KEY"); //put ssl provided api_token here
            $api_secret = env("NEXMO_SECRET"); // put ssl provided sid here

            $params = [
                "api_key" => $api_key,
                "api_secret" => $api_secret,
                "from" => $from,
                "text" => $text,
                "to" => $to
            ];

            $url = "https://rest.nexmo.com/sms/json";
            $params = json_encode($params);

            $ch = curl_init(); // Initialize cURL
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
            curl_setopt(
                $ch,
                CURLOPT_HTTPHEADER,
                array(
                    'Content-Type: application/json',
                    'Content-Length: ' . strlen($params),
                    'accept:application/json'
                )
            );
            $response = curl_exec($ch);
            curl_close($ch);

            return $response;
        } elseif (OtpConfiguration::where('type', 'twillo')->first()->value == 1) {
            $sid = env("TWILIO_SID"); // Your Account SID from www.twilio.com/console
            $token = env("TWILIO_AUTH_TOKEN"); // Your Auth Token from www.twilio.com/console

            $client = new Client($sid, $token);
            try {
                $message = $client->messages->create(
                    $to, // Text this number
                    array(
                        'from' => env('VALID_TWILLO_NUMBER'), // From a valid Twilio number
                        'body' => $text
                    )
                );
            } catch (\Exception $e) {

            }

        } elseif (OtpConfiguration::where('type', 'ssl_wireless')->first()->value == 1) {
            $token = env("SSL_SMS_API_TOKEN"); //put ssl provided api_token here
            $sid = env("SSL_SMS_SID"); // put ssl provided sid here

            $params = [
                "api_token" => $token,
                "sid" => $sid,
                "msisdn" => $to,
                "sms" => $text,
                "csms_id" => date('dmYhhmi') . rand(10000, 99999)
            ];

            $url = env("SSL_SMS_URL");
            $params = json_encode($params);

            $ch = curl_init(); // Initialize cURL
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
            curl_setopt(
                $ch,
                CURLOPT_HTTPHEADER,
                array(
                    'Content-Type: application/json',
                    'Content-Length: ' . strlen($params),
                    'accept:application/json'
                )
            );

            $response = curl_exec($ch);

            curl_close($ch);

            return $response;
        } elseif (OtpConfiguration::where('type', 'fast2sms')->first()->value == 1) {

            if (strpos($to, '+91') !== false) {
                $to = substr($to, 3);
            }

            $fields = array(
                "sender_id" => env("SENDER_ID"),
                "message" => $text,
                "language" => env("LANGUAGE"),
                "route" => env("ROUTE"),
                "numbers" => $to,
            );

            $auth_key = env('AUTH_KEY');

            $curl = curl_init();

            curl_setopt_array(
                $curl,
                array(
                    CURLOPT_URL => "https://www.fast2sms.com/dev/bulkV2",
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => "",
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 30,
                    CURLOPT_SSL_VERIFYHOST => 0,
                    CURLOPT_SSL_VERIFYPEER => 0,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => "POST",
                    CURLOPT_POSTFIELDS => json_encode($fields),
                    CURLOPT_HTTPHEADER => array(
                        "authorization: $auth_key",
                        "accept: */*",
                        "cache-control: no-cache",
                        "content-type: application/json"
                    ),
                )
            );

            $response = curl_exec($curl);
            $err = curl_error($curl);

            curl_close($curl);

            return $response;
        } elseif (OtpConfiguration::where('type', 'mimo')->first()->value == 1) {
            $token = MimoUtility::getToken();

            MimoUtility::sendMessage($text, $to, $token);
            MimoUtility::logout($token);
        }
    }
}





function generateSerialNumber(int $id)
{
    $start = 0; // 0 = A, 702 or 703 = AAA, adjust accordingly
    $letters_value = $start + (ceil($id / 999) - 1);
    $numbers = ($id % 999 === 0) ? 999 : $id % 999;

    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $base = strlen($characters);
    $letters = '';

    // while there are still positive integers to divide
    while ($letters_value) {
        $current = $letters_value % $base;
        $letters = $characters[$current] . $letters;
        $letters_value = floor($letters_value / $base);
    }

    return $letters . '-' . sprintf('%03d', $numbers);
}








function checkPhoneNumber($phone)
{

    if (Str::length($phone) == 13 && Str::startsWith($phone, '+967')) {
        // return $phone;
        return substr($phone, 4, 13);
    } elseif (Str::length($phone) == 9) {
        return $phone;
    }

    // if (Str::startsWith($phone,'77')) {
    //     return Str::length($phone);
    // }
}
function exact_length($input, $length)
{
    return (strlen($input) == $length);
}


function getUnserializeData($data)
{
    if (!empty($data)) {
        $fixed_data = preg_replace_callback(
            '!s:(\d+):"(.*?)";!',
            function ($match) {
                return ($match[1] == strlen($match[2])) ? $match[0] : 's:' . strlen($match[2]) . ':"' . $match[2] . '";';
            },
            $data
        );
        return unserialize($fixed_data);
    } else {
        return '';
    }
}






if (!function_exists('getUserRoleType')) {
    function getUserRoleType($user)
    {

        // $user = \App\User::where('email', $email)->find($user_id);
        if ($user->hasRole(['admin', 'subadmin', 'users', 'chating'])) {
            return 'admin';
        } elseif ($user->hasRole(['client'])) {
            return 'client';
        } elseif ($user->hasRole(['support', 'usersSuppliers', 'sup3'])) {
            return 'admin';
        }
    }
}



if (!function_exists('isAdmin')) {
    function isAdmin()
    {

        // $user = \App\User::where('email', $email)->find($user_id);
        if (Auth::check() && auth()->user()->hasRole(['admin', 'subadmin', 'users', 'chating'])) {
            return true;
        }
        return false;
    }
}


if (!function_exists('isSupplier')) {
    function isSupplier()
    {

        // $user = \App\User::where('email', $email)->find($user_id);
        if (Auth::check() && auth()->user()->hasRole(['supplier'])) {
            return true;
        }
        return false;
    }
}



if (!function_exists('CheckBalance')) {
    function CheckBalance($total)
    {
        if (\Auth::user() && \Auth::user()->balance > $total) {
            return true;
        }

        return false;
    }
}


function getPluckDataTableModelNameBranches($Model, $translatef, $fieldname = 'name')
{


    $prefex = array('' => __("lang.select"));
    try {
        $prefexModel = "App\Models";

        if (auth()->user()->hasRole('usersSuppliers')) {


            $supplier_id = auth()->user()->user_supplier->supplier_id;


            $prefex = array('' => "كل الفروع");
            $list = $prefex + auth()->user()->user_branches->pluck('name', 'id')->toArray();


        } elseif (auth()->user()->hasRole('supplier')) {
            $supplier_id = auth()->user()->supplier->id;

            $prefex = array('' => "كل الفروع");
            $list = $prefex + $Model::where("supplier_id", $supplier_id)->pluck('name', 'id')->toArray();
        }

        // $supplier_id=auth()->user()->supplier->id;

        //   $prefex=array(''=>"كل الفروع");
//    $list=$prefex+$Model::where("supplier_id",$supplier_id)->pluck('name','id')->toArray();
//    dd($list);
        return $list;
    } catch (\ModelNotFoundException $e) {
        return $prefex;
    } catch (\Exception $e) {
        return $prefex;
    }



}
if (!function_exists('is_empty')) {
    /**
     * Limit the number of characters in a string.
     *
     * @param  string  $value
     * @param  int     $limit
     * @param  string  $end
     * @return string
     *
     * @deprecated Str::limit() should be used directly instead. Will be removed in Laravel 6.0.
     */
    function is_empty($array)
    {
        if (empty($array)) {
            return true;
        }

        if (is_array($array) && count($array) == 0) {
            return true;
        } elseif (is_object($array) && $array->isEmpty()) {
            return true;
        }

        return false;
    }
}

function getValByKey($items, $key)
{

    return array_filter(array_map(function ($n) use ($key) {
        if (isset($n[$key]))
            return $n[$key];
    }, $items));


}

function getArrayByval($items, $val)
{

    $newlitems = [];

    foreach ($items as $key => $value) {
        if ($value == $val) {
            $newlitems[] = $key;

        }
    }
    return $newlitems;

    //return  array_filter(array_map(function($n) use($val) {   if(isset($n[$key]))return $n[$key]; }, $items));


}

function getFilterArraySupplire($items)
{

    $pluckSublier = \Arr::pluck($items, 'suppliers');
    $pluckSublier = \Arr::flatten($pluckSublier, 1);
    $pluckSublier = \Arr::pluck($pluckSublier, 'id');
    $array_unique = array_unique($pluckSublier);
    return $array_unique;


}

if (!function_exists('SessionForget')) {
    function SessionForget()
    {

        \Session::forget('coupon_id');
        \Session::forget('coupon_discount');
    }
}



if (!function_exists('str_slug')) {



    function str_slug($string, $separator = '-')
    {
        if (is_null($string)) {
            return "";
        }

        $string = trim($string);

        $string = mb_strtolower($string, "UTF-8");
        ;
        // $string = preg_replace("'"," ", $string);
        $string = preg_replace("/[^a-z0-9_\sءاأإآؤئبتثجحخدذرزسشصضطظعغفقكلمنهويةى]#u/", "", $string);

        $string = preg_replace("/[\s-]+/", " ", $string);

        $string = preg_replace("/[\s_]/", $separator, $string);

        return $string;
    }


}
