<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//Editor de texto
$routes->get('editor', 'EditorController::index');
$routes->post('editor/saveContent', 'EditorController::saveContent');
$routes->post('editor/loadImage', 'EditorController::loadImage');


//Pdf
$routes->get('pdf', 'PdfController::index');
$routes->get('pdf-gerar', 'PdfController::pdf_gerar');
$routes->get('pdf-gerar-imagem', 'PdfController::pdf_gerar_imagem');
$routes->get('pdf-gerar-css-externo', 'PdfController::pdf_gerar_css_externo');
$routes->get('pdf-gerar-relatorio-bd', 'PdfController::pdf_gerar_relatorio_bd');

$routes->post('pdf-gerar-relatorio-filtro-bd', 'PdfController::pdf_gerar_relatorio_filtro_bd');

$routes->post('pdf-ler', 'PdfController::pdf_ler');

//Leafletjs

$routes->get('leaflet', 'LeafletController::index');


$routes->get('visjs',     'VisController::index');
$routes->get('visjs-get', 'VisController::recupera_vinculos');

// Onlyoffice
$routes->get('document/(:any)', 'DocumentController::editor/$1');
$routes->post('document/callback/(:any)', 'DocumentController::callback/$1');

$routes->get('uploads/(:any)', function($file){
    $path = WRITEPATH . "uploads/$file";
    if(file_exists($path)){
        return response()->download($path, null, true);
    }
    throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
});
