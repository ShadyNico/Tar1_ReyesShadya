<!--No sabía que enlaces poner-->
<?php
class Link {

    public static function getAll() {
        return [
            "Herramientas de Desarrollo" => [
                ["url"=>"https://git-scm.com/","descripcion"=>"Sistema de control de versiones"],
                ["url"=>"https://code.visualstudio.com/","descripcion"=>"Editor de código"]
            ],
            "Recursos Educativos" => [
                ["url"=>"https://www.php.net/manual/es/","descripcion"=>"Manual PHP"],
                ["url"=>"https://developer.mozilla.org/es/docs/Web","descripcion"=>"MDN Docs"]
            ],
            "Frameworks PHP" => [
                ["url"=>"https://laravel.com/","descripcion"=>"Framework Laravel"],
                ["url"=>"https://symfony.com/","descripcion"=>"Framework Symfony"]
            ]
        ];
    }
}
