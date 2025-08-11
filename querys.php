<?php

require_once 'conexao.php'; // Define $conn global

$funcao = isset($_GET['func']) ? $_GET['func'] : null;

switch ($funcao) {
    case 'Auth':
        $args = isset($_GET['args']) ? $_GET['args'] : '';
        $split_values = explode(',', $args);
        $email = $split_values[0];
        $senha = $split_values[1];
        echo authUser($email, $senha);
        break;

    case 'updateFunc':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $nome = isset($_GET['nome']) ? $_GET['nome'] : null;
        $email = isset($_GET['email']) ? $_GET['email'] : null;
        $senha = isset($_GET['senha']) ? $_GET['senha'] : '';
        $funcao = isset($_GET['funcao']) ? $_GET['funcao'] : null;
        $status = isset($_GET['status']) ? $_GET['status'] : null;

        if (!$id || !$nome || !$email || !$funcao || $status === null) {
            echo json_encode(["erro" => "Parâmetros incompletos"]);
            exit;
        } else {
            echo attUser($id, $nome, $email, $funcao, $status);
        }
        break;

    case 'Comandas':
        echo getComandasView();
        break;

    case 'ComandasFunc':
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        echo getComandasViewFunc($id);
        break;

    case 'getFunc':
        echo getFunc();
        break;

    case 'getFuncById':
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        echo getFuncById($id);
        break;

    case 'Pedidos':
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        echo getPedidosComanda($id);
        break;

    case 'PedidoAlt':
        $pedidoId = isset($_GET['pedId']) ? intval($_GET['pedId']) : 0;
        $newStatus = isset($_GET['newStatus']) ? $_GET['newStatus'] : '';
        echo modificarStatusItemPedido($pedidoId, $newStatus);
        break;

    default:
        echo json_encode(["erro" => "Função não encontrada"]);
        break;
}

// === Funções estilo 2010 ===

function authUser($email, $senha) {
    $email = mysql_real_escape_string($email);
    $senha = mysql_real_escape_string($senha);

    $sql = "CALL authUser('$email', '$senha')";
    $res = mysql_query($sql);

    $dados = array();
    while ($row = mysql_fetch_assoc($res)) {
        $dados[] = $row;
    }
    return json_encode($dados);
}

function getFunc() {
    $res = mysql_query("CALL getFunc()");
    $dados = array();

    while ($row = mysql_fetch_assoc($res)) {
        $dados[] = $row;
    }
    return json_encode($dados);
}

function getFuncById($id) {
    $id = intval($id);
    $res = mysql_query("CALL getFuncById($id)");
    $dados = array();

    while ($row = mysql_fetch_assoc($res)) {
        $dados[] = $row;
    }
    return json_encode($dados);
}

function getComandasView() {
    $res = mysql_query("CALL comandaView()");
    $dados = array();

    while ($row = mysql_fetch_assoc($res)) {
        $dados[] = $row;
    }
    return json_encode($dados);
}

function getComandasViewFunc($id) {
    $id = intval($id);
    $res = mysql_query("CALL comandaViewFunc($id)");
    $dados = array();

    while ($row = mysql_fetch_assoc($res)) {
        $dados[] = $row;
    }
    return json_encode($dados);
}

function getPedidosComanda($id) {
    $id = intval($id);
    $res = mysql_query("CALL pedidosComanda($id)");
    $dados = array();

    while ($row = mysql_fetch_assoc($res)) {
        $dados[] = $row;
    }
    return json_encode($dados);
}

function attUser($id, $nome, $email, $funcao, $status) {
    $id = intval($id);
    $nome = mysql_real_escape_string($nome);
    $email = mysql_real_escape_string($email);
    $funcao = mysql_real_escape_string($funcao);
    $status = intval($status);

    $sql = "CALL AtualizarFuncionario($id, '$nome', '$email', '$funcao', $status)";
    $res = mysql_query($sql);

    $dados = array();
    while ($row = mysql_fetch_assoc($res)) {
        $dados[] = $row;
    }
    return json_encode($dados);
}

function modificarStatusItemPedido($pedidoId, $novoStatus) {
    $pedidoId = intval($pedidoId);
    $novoStatus = mysql_real_escape_string($novoStatus);

    $sql = "CALL modificarStatusItemPedido($pedidoId, '$novoStatus')";
    $res = mysql_query($sql);

    $dados = array();
    while ($row = mysql_fetch_assoc($res)) {
        $dados[] = $row;
    }
    return json_encode($dados);
}
?>
