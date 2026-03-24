<?php
header("Content-Type: application/json; charset=utf-8");
$titulo = $_POST["titulo"] ?? "Sem título";
$data = $_POST["data"] ?? "00/00/0000";
$local = $_POST["local"] ?? "Sem local";
$resultado = [
   "status" => "sucesso",
   "metodo" => "POST",
   "tema" => "Eventos da Etec",
   "mensagem" => "Evento cadastrado com sucesso.",
   "evento" => [
      "id" => $id,
      "titulo" => $titulo,
      "data" => $data,
      "local" => $local

      
   ]
];

http_response_code(200);
echo json_encode($resultado, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>