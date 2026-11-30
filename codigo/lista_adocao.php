<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$idtutor = $_SESSION['idtutor'];

$sql = "SELECT animal.nome, adocao.data_adocao
        FROM adocao
        INNER JOIN animal
        ON adocao.animal_idanimal = animal.idanimal
        WHERE adocao.tutor_idtutor = ?";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $idtutor);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);
?>

<h1>Minhas adoções</h1>

<?php
if (mysqli_num_rows($resultado) > 0) {
    while ($adocao = mysqli_fetch_array($resultado)) {
        echo "Animal: " . $adocao['nome'];
        echo " - Data: " . $adocao['data_adocao'];
        echo "<br>";
    }
} else {
    echo "Você ainda não tem adoções.";
}
?>