<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use Firebase\JWT\JWT;

// Onlyoffice
class DocumentController extends BaseController
{
    public function editor($fileName = 'teste.docx')
    {
        $filePath = WRITEPATH . "uploads/$fileName";
        if (!file_exists($filePath)) {
            copy(APPPATH . "Resources/modelo.docx", $filePath);
        }

        $serverUrl = "http://192.168.18.4:8081";

        $config = [
            "document" => [
                "fileType" => "docx",
                "key" => md5($fileName . time()),
                "title" => $fileName,
                "url" => base_url("uploads/$fileName"),
            ],
            "editorConfig" => [
                "callbackUrl" => $serverUrl . "/document/callback/$fileName",
                "user" => [
                    "id" => session()->get('user_id') ?? "1",
                    "name" => session()->get('nome') ?? 'Usuário Teste',
                ],
            ],
        ];

        // Secret deve ser o mesmo que está no local.json do OnlyOffice
        $secret = "7qY6sfobo7JrTND9pXhFWjUs7kDkoAAk";
        $token = JWT::encode($config, $secret, 'HS256');
        $config["token"] = $token;

        return view('Onlyoffice/document_editor', [
            'config' => json_encode($config, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        ]);
    }

    public function callback($fileName)
    {
        $data = json_decode(file_get_contents("php://input"), true);

        log_message('debug', 'OnlyOffice callback: ' . json_encode($data));

        if (isset($data['status']) && $data['status'] == 2) {
            if (!empty($data['url'])) {
                $fileUrl = $data['url'];
                $newContent = @file_get_contents($fileUrl);
                if ($newContent !== false) {
                    file_put_contents(WRITEPATH . "uploads/$fileName", $newContent);
                    log_message('debug', "Documento $fileName atualizado com sucesso.");
                } else {
                    log_message('error', "Falha ao baixar arquivo de $fileUrl");
                }
            }
        }



        // Sempre responder JSON, senão o OnlyOffice tenta de novo
        return $this->response->setJSON([
            "error" => 0
        ]);
    }
}
