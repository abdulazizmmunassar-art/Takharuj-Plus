<?php

namespace InfyOm\Generator\Generators\Scaffold;

use Exception;
use Illuminate\Support\Str;
use InfyOm\Generator\Generators\BaseGenerator;
use InfyOm\Generator\Generators\ViewServiceProviderGenerator;
use InfyOm\Generator\Utils\HTMLFieldGenerator;

use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Filesystem\Filesystem;
// use Illuminate\Support\Collection;
use Illuminate\Support\Arr;
// use Illuminate\Support\Str;

class ViewGenerator extends BaseGenerator
{
    private string $templateType;
    private string $templateViewPath;

    public function __construct()
    {
        parent::__construct();

        $this->path = $this->config->paths->views;
        $this->templateType = config('laravel_generator.templates', 'adminlte-templates');
        $this->templateViewPath = $this->templateType.'::templates';
    }

    public function generate()
    {
        if (!file_exists($this->path)) {
            mkdir($this->path, 0755, true);
        }

//        $htmlInputs = Arr::pluck($this->config->fields, 'htmlInput');

        //TODO: Manage files
//        if (in_array('file', $htmlInputs)) {
//            $this->config->addDynamicVariable('$FILES$', ", 'files' => true");
//        }

        $this->config->commandComment(infy_nl().'Generating Views...');

        if ($this->config->getOption('views')) {
            $viewsToBeGenerated = explode(',', $this->config->getOption('views'));

            if (in_array('index', $viewsToBeGenerated)) {
                $this->generateTable();
                $this->generateIndex();
            }

            if (count(array_intersect(['create', 'update'], $viewsToBeGenerated)) > 0) {
                $this->generateFields();
            }

            if (in_array('create', $viewsToBeGenerated)) {
                $this->generateCreate();
            }

            if (in_array('edit', $viewsToBeGenerated)) {
                $this->generateUpdate();
            }

            if (in_array('show', $viewsToBeGenerated)) {
                $this->generateShowFields();
                $this->generateShow();
            }
        } else {
            $this->generateTable();
            $this->generateIndex();
            $this->generateFields();
            $this->generateCreate();
            $this->generateUpdate();
            $this->generateShowFields();
            $this->generateShow();
            $this->generateLanguage();
        }
        $this->config->commandComment('Views created: ');
    }

    protected function generateTable()
    {
        if ($this->config->tableType === 'livewire') {
            return;
        }

        switch ($this->config->tableType) {
            case 'blade':
                $templateData = $this->generateBladeTableBody();
                break;

            case 'datatables':
                $templateData = $this->generateDataTableBody();
                $this->generateDataTableActions();
                break;

            default:
                throw new Exception('Invalid Table Type');
        }

        g_filesystem()->createFile($this->path.'table.blade.php', $templateData);

        $this->config->commandInfo('table.blade.php created');
    }

    protected function generateDataTableBody(): string
    {
        return view($this->templateViewPath.'.scaffold.table.datatable.body')->render();
    }

    protected function generateDataTableActions()
    {
        $templateData = view($this->templateViewPath.'.scaffold.table.datatable.actions')->render();

        g_filesystem()->createFile($this->path.'datatables_actions.blade.php', $templateData);

        $this->config->commandInfo('datatables_actions.blade.php created');
    }

    protected function generateBladeTableBody(): string
    {
        $tableBodyFields = [];

        foreach ($this->config->fields as $field) {
            if (!$field->inIndex) {
                continue;
            }

            $tableBodyFields[] = view($this->templateViewPath.'.scaffold.table.blade.cell', [
                'modelVariable' => $this->config->modelNames->camel,
                'fieldName'     => $field->name,
            ])->render();
        }

        $tableBodyFields = implode(infy_nl_tab(1, 5), $tableBodyFields);

        $paginate = view($this->templateViewPath.'.scaffold.paginate')->render();

        return view($this->templateViewPath.'.scaffold.table.blade.body', [
            'fieldHeaders' => $this->generateTableHeaderFields(),
            'fieldBody'    => $tableBodyFields,
            'paginate'     => $paginate,
        ])->render();
    }

    protected function generateTableHeaderFields(): string
    {
        $headerFields = [];

        foreach ($this->config->fields as $field) {
            if (!$field->inIndex) {
                continue;
            }

            $headerFields[] = view(
                $this->templateType.'::templates.scaffold.table.blade.header',
                $field->variables()
            )->render();
        }

        return implode(infy_nl_tab(1, 4), $headerFields);
    }

    protected function generateIndex()
    {
        switch ($this->config->tableType) {
            case 'datatables':
            case 'blade':
                $tableReplaceString = "@include('".$this->config->prefixes->getViewPrefixForInclude().$this->config->modelNames->snakePlural.".table')";
                break;

            case 'livewire':
                $tableReplaceString = view($this->templateViewPath.'.scaffold.table.livewire.body')->render();
                break;

            default:
                throw new Exception('Invalid table type');
        }

        $templateData = view($this->templateViewPath.'.scaffold.index', ['table' => $tableReplaceString])
            ->render();

        g_filesystem()->createFile($this->path.'index.blade.php', $templateData);

        $this->config->commandInfo('index.blade.php created');
    }

    protected function generateFields()
    {
        $htmlFields = [];

        foreach ($this->config->fields as $field) {
            if (!$field->inForm) {
                continue;
            }

            $htmlFields[] = HTMLFieldGenerator::generateHTML(
                $field,
                $this->templateViewPath
            );

            // TODO
//            if ($field->htmlType == 'selectTable') {
//                $inputArr = explode(',', $field->htmlValues[1]);
//                $columns = '';
//                foreach ($inputArr as $item) {
//                    $columns .= "'$item'" . ',';  //e.g 'email,id,'
//                }
//                $columns = substr_replace($columns, '', -1); // remove last ,
//
//                $htmlValues = explode(',', $field->htmlValues[0]);
//                $selectTable = $htmlValues[0];
//                $modalName = null;
//                if (count($htmlValues) == 2) {
//                    $modalName = $htmlValues[1];
//                }
//
//                $tableName = $this->config->tableName;
//                $viewPath = $this->config->prefixes->view;
//                if (!empty($viewPath)) {
//                    $tableName = $viewPath . '.' . $tableName;
//                }
//
//                $variableName = Str::singular($selectTable) . 'Items'; // e.g $userItems
//
//                $fieldTemplate = $this->generateViewComposer($tableName, $variableName, $columns, $selectTable, $modalName);
//            }
        }

        g_filesystem()->createFile($this->path.'fields.blade.php', implode(infy_nls(2), $htmlFields));
        $this->config->commandInfo('field.blade.php created');
    }

    private function generateViewComposer($tableName, $variableName, $columns, $selectTable, $modelName = null): string
    {
        $templateName = 'scaffold.fields.select';
        if ($this->config->isLocalizedTemplates()) {
            $templateName .= '_locale';
        }
        $fieldTemplate = get_template($templateName, $this->templateType);

        $viewServiceProvider = new ViewServiceProviderGenerator();
        $viewServiceProvider->generate();
        $viewServiceProvider->addViewVariables($tableName.'.fields', $variableName, $columns, $selectTable, $modelName);

        return str_replace(
            '$INPUT_ARR$',
            '$'.$variableName,
            $fieldTemplate
        );
    }

    protected function generateCreate()
    {
        $templateData = view($this->templateViewPath.'.scaffold.create')->render();

        g_filesystem()->createFile($this->path.'create.blade.php', $templateData);
        $this->config->commandInfo('create.blade.php created');
    }

    protected function generateUpdate()
    {
        $templateData = view($this->templateViewPath.'.scaffold.edit')->render();

        g_filesystem()->createFile($this->path.'edit.blade.php', $templateData);
        $this->config->commandInfo('edit.blade.php created');
    }

    protected function generateShowFields()
    {
        $fieldsStr = '';

        foreach ($this->config->fields as $field) {
            if (!$field->inView) {
                continue;
            }

            $fieldsStr .= view($this->templateViewPath.'.scaffold.show_field', $field->variables());
            $fieldsStr .= infy_nls(2);
        }

        g_filesystem()->createFile($this->path.'show_fields.blade.php', $fieldsStr);
        $this->config->commandInfo('show_fields.blade.php created');
    }

    protected function generateShow()
    {
        $templateData = view($this->templateViewPath.'.scaffold.show')->render();

        g_filesystem()->createFile($this->path.'show.blade.php', $templateData);
        $this->config->commandInfo('show.blade.php created');
    }
     private function getLangArray(){
        
        // $modelNames->camel = Str::camel($modelNames->name);
        // $modelNames->camelPlural = Str::camel($modelNames->plural);
        // $modelNames->snake = Str::snake($modelNames->name);
        // $modelNames->snakePlural = Str::snake($modelNames->plural);
        // $modelNames->dashed = Str::kebab($modelNames->name);
        // $modelNames->dashedPlural = Str::kebab($modelNames->plural);
        // $modelNames->human = Str::title(str_replace('_', ' ', $modelNames->snake));
        // $modelNames->humanPlural = Str::title(str_replace('_', ' ', $modelNames->snakePlural))


        $snake =$this->config->modelNames->snake;
        $snake =$this->config->modelNames->snake;
        $lang = [
            $snake => $this->getTransArray($this->config->modelNames->snake),
            $snake."_plural" => $this->getTransArray($this->config->modelNames->snake),
            //  $snake."_desc" => $this->getTransArray($this->commandData->config->mHumanPlural.' Management'),
         //  $snake."_edit" => $this->getTransArray('Edit '.$this->commandData->config->mHuman),
          // $snake."_table" => $this->getTransArray($this->commandData->config->mHumanPlural.' List'),
         // $snake."_create" => $this->getTransArray('Create '.$this->commandData->config->mHuman),
        ];
        foreach ($this->config->fields as $field) {
            $title = preg_replace('/-|_/',' ',Str::title($field->name));
            if($field->inIndex || $field->inForm){
                $lang[$snake.'_'.$field->name] = $this->getTransArray($title);
            }
            // if($field->inForm){
            //     $lang[$snake.'_'.$field->name.'_help'] = $this->getTransArray('Insert '.$title);
            //     $lang[$snake.'_'.$field->name.'_placeholder'] = $this->getTransArray('Insert '.$title);
            // }
        }
        return $lang;
    }
    private function getTransArray($string = ''){
        $result = [];
        foreach ($this->languages() as $codelang){
            $result[$codelang] = $string;
        }
        return $result;
    }
    public function languages()
    {
      $path=realpath(base_path('resources/lang'));
      $disk=new Filesystem;
        $languages = array_map(function ($directory) {
            return basename($directory);
        }, $disk->directories($path));

        $languages = array_filter($languages, function ($directory) {
            return $directory != 'vendor' && $directory != 'json';
        });

        sort($languages);

        return Arr::except($languages, ['vendor', 'json']);
    }
    private function generateLanguage()
    {
        $this->fillKeys('lang', $this->getLangArray());
    }
    public function fillKeys($fileName, array $keys)
    {

      $path=realpath(base_path('resources/lang'));
        $appends = [];

        foreach ($keys as $key => $values) {
            foreach ($values as $languageKey => $value) {
                $filePath = $path."/{$languageKey}/{$fileName}.php";

                Arr::set($appends[$filePath], $key, $value);
            }
        }

        foreach ($appends as $filePath => $values) {
            $fileContent = $this->getFileContent($filePath, true);

            $newContent = array_replace_recursive($fileContent, $values);

            $this->writeFile($filePath, $newContent);
        }
    }
    public function getFileContent($filePath, $createIfNotExists = false)
    {

      $path=realpath(base_path('resources/lang'));

       $disk=new Filesystem;
        if ($createIfNotExists && ! $disk->exists($filePath)) {
            if (! $disk->exists($directory = dirname($filePath))) {
                mkdir($directory, 0777, true);
            }

            file_put_contents($filePath, "<?php\n\nreturn [];");

            return [];
        }

        try {
            return (array) include $filePath;
        } catch (\ErrorException $e) {
            throw new FileNotFoundException('File not found: '.$filePath);
        }
    }

    public function writeFile($filePath, array $translations)
    {
        $content = "<?php \n\nreturn [";

        $content .= $this->stringLineMaker($translations);

        $content .= "\n];";

        file_put_contents($filePath, $content);
    }
    private function stringLineMaker($array, $prepend = '')
    {
        $output = '';

        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $value = $this->stringLineMaker($value, $prepend.'    ');

                $output .= "\n{$prepend}    '{$key}' => [{$value}\n{$prepend}    ],";
            } else {
                $value = str_replace('\"', '"', addslashes($value));

                $output .= "\n{$prepend}    '{$key}' => '{$value}',";
            }
        }

        return $output;
    }
    public function rollback($views = [])
    {
        $files = [
            'table.blade.php',
            'index.blade.php',
            'fields.blade.php',
            'create.blade.php',
            'edit.blade.php',
            'show.blade.php',
            'show_fields.blade.php',
        ];

        if (!empty($views)) {
            $files = [];
            foreach ($views as $view) {
                $files[] = $view.'.blade.php';
            }
        }

        if ($this->config->tableType === 'datatables') {
            $files[] = 'datatables_actions.blade.php';
        }

        foreach ($files as $file) {
            if ($this->rollbackFile($this->path, $file)) {
                $this->config->commandComment($file.' file deleted');
            }
        }
    }
}
