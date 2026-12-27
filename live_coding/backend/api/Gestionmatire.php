<?php
require_once __DIR__ ."/../class/Matiere.php";
header('Content-Type: application/json');

class Gestionmatiere{
    private string $path_file;

    public function __construct(){
        $this->path_file=__DIR__ ."/../database/gestionmatiere.json";
    }
    public function afficherMatiere(){
        $content=file_get_contents($this->path_file);
        $matiere=json_decode($content,true);
        echo json_encode($matiere);
    }
    public function ajoutermatiere(){
        $content=file_get_contents($this->path_file);
        $matiere=json_decode($content,true);
        $data=json_decode(file_get_contents("php://input"),true);
        $matiere[]=[
            "id_matiere"=>count($matiere)+1,
            "nom_matiere"=>$data["nom_matiere"],
            "description"=>$data["description"]
        ];
        file_put_contents($this->path_file,json_encode($matiere,JSON_PRETTY_PRINT));
        echo json_encode($matiere);
    }
    public function requestTraitement(){
        $method=$_SERVER["REQUEST_METHOD"];
        if($method=="GET"){
            $this->afficherMatiere();
            return; 
        }
        if($method =="POST"){
            $this->ajoutermatiere();
            return;
        }
        http_response_code(405);
        echo json_encode(["success"=>false,"message"=>"Méthode nom autorisée"]);
    }
}
$api= new Gestionmatiere();
$api->requestTraitement();
?>



