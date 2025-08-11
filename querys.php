<?php

require_once 'conexao.php'; // ou onde estiver sua conexão

$funcao = $_GET['func'] ?? null;

switch ($funcao) {
    case 'Auth':
        $args = $_GET['args'] ?? '';
        $split_values = explode(',', $args);
        $email = $split_values[0];
        $senha= $split_values[1];

        echo (authUser($conn, $email, $senha));
        break;
    case 'updateFunc':
        // Pegando os parâmetros recebidos por GET
        $id = $_GET['id'] ?? null;
        $nome = $_GET['nome'] ?? null;
        $email = $_GET['email'] ?? null;
        $senha = $_GET['senha'] ?? ''; // senha pode ser opcional
        $funcao = $_GET['funcao'] ?? null;
        $status = $_GET['status'] ?? null;
        // Verificação simples
        if (!$id || !$nome || !$email || !$funcao || $status === null) {
            echo json_encode(["erro" => "Parâmetros incompletos"]);
            exit;
        } else {
            echo (attUser($conn, $id, $nome, $email, $funcao, $status));
        }
        break;
    case 'Comandas':
        echo (getComandasView($conn));
        break;
    case 'ComandasFunc':
        $id = intval($_GET['id'] ?? 0);
        echo (getComandasViewFunc($conn, $id));
        break;
    case 'getFunc':
        echo (getFunc($conn));
        break;
    case 'getFuncById':
        $id = intval($_GET['id']);
        echo (getFuncById($conn, $id));
        break;
    case 'Pedidos':
        $id = intval($_GET['id'] ?? 0);
        echo (getPedidosComanda($conn, $id));
        break;
    case 'PedidoAlt':
        $pedidoId = intval($_GET['pedId'] ?? 0);
        $newStatus = $_GET['newStatus'] ?? '';
        print($pedidoId);
        print($newStatus);        
        echo (modificarStatusItemPedido($conn, $pedidoId, $newStatus));
        break;
    default:
        # code...
        break;
}


function getComandasView($conn) {
    header('Content-Type: application/json');
    
    // Executar a procedure
    $query = "CALL comandaView()";
    
    if ($stmt = $conn->prepare($query)) {
    
        if ($stmt->execute()) {
            $result = $stmt->result_metadata(); // pega metadados
    
            $fields = array();
            $row = array();
    
            while ($field = $result->fetch_field()) {
                $fields[] = &$row[$field->name];
            }
            
            call_user_func_array(array($stmt, 'bind_result'), $fields);
    
            $dados = array();
            
            while ($stmt->fetch()) {
                $linha = array();
                foreach ($row as $key => $val) {
                    $linha[$key] = $val;
                }
                $dados[] = $linha;
            }
            return json_encode($dados);
        } else {
            return json_encode(array("erro" => "Erro ao executar procedure."));
        }   
    
        $stmt->close();
    } else {
        return json_encode(array("erro" => "Erro na preparação da query."));
    }
    $conn->close();
}

function getFunc($conn) {
    header('Content-Type: application/json');
    
    // Executar a procedure
    $query = "CALL getFunc()";
    
    if ($stmt = $conn->prepare($query)) {
    
        if ($stmt->execute()) {
            $result = $stmt->result_metadata(); // pega metadados
    
            $fields = array();
            $row = array();
    
            while ($field = $result->fetch_field()) {
                $fields[] = &$row[$field->name];
            }
            
            call_user_func_array(array($stmt, 'bind_result'), $fields);
    
            $dados = array();
            
            while ($stmt->fetch()) {
                $linha = array();
                foreach ($row as $key => $val) {
                    $linha[$key] = $val;
                }
                $dados[] = $linha;
            }
            return json_encode($dados);
        } else {
            return json_encode(array("erro" => "Erro ao executar procedure."));
        }   
    
        $stmt->close();
    } else {
        return json_encode(array("erro" => "Erro na preparação da query."));
    }
    $conn->close();
}

function getFuncById($conn, $id) {
    header('Content-Type: application/json');
    
    // Executar a procedure
    $query = "CALL getFuncById($id)";
    
    if ($stmt = $conn->prepare($query)) {
    
        if ($stmt->execute()) {
            $result = $stmt->result_metadata(); // pega metadados
    
            $fields = array();
            $row = array();
    
            while ($field = $result->fetch_field()) {
                $fields[] = &$row[$field->name];
            }
            
            call_user_func_array(array($stmt, 'bind_result'), $fields);
    
            $dados = array();
            
            while ($stmt->fetch()) {
                $linha = array();
                foreach ($row as $key => $val) {
                    $linha[$key] = $val;
                }
                $dados[] = $linha;
            }
            return json_encode($dados);
        } else {
            return json_encode(array("erro" => "Erro ao executar procedure."));
        }   
    
        $stmt->close();
    } else {
        return json_encode(array("erro" => "Erro na preparação da query."));
    }
    $conn->close();
}

function getComandasViewFunc($conn, $id) {
    header('Content-Type: application/json');
    
    // Executar a procedure
    $query = "CALL comandaViewFunc($id)";
    
    if ($stmt = $conn->prepare($query)) {
    
        if ($stmt->execute()) {
            $result = $stmt->result_metadata(); // pega metadados
    
            $fields = array();
            $row = array();
    
            while ($field = $result->fetch_field()) {
                $fields[] = &$row[$field->name];
            }
            
            call_user_func_array(array($stmt, 'bind_result'), $fields);
    
            $dados = array();
            
            while ($stmt->fetch()) {
                $linha = array();
                foreach ($row as $key => $val) {
                    $linha[$key] = $val;
                }
                $dados[] = $linha;
            }
            return json_encode($dados);
        } else {
            return json_encode(array("erro" => "Erro ao executar procedure."));
        }   
    
        $stmt->close();
    } else {
        return json_encode(array("erro" => "Erro na preparação da query."));
    }
    $conn->close();
}



function attUser($conn, $id, $nome, $email, $funcao, $status) {
    header('Content-Type: application/json');

    // Executar a procedure
    $id = intval($id); // força ser inteiro
    $query = "CALL AtualizarFuncionario($id, $nome, $email, $funcao, $status)"; // define a query e passa dependencias

    if ($stmt = $conn->prepare($query)) { // Verica se a query esta pronta
    
        if ($stmt->execute()) { // Verifica se a execucao resultou em algo
            $result = $stmt->result_metadata(); // pega metadados
    
            $fields = array();
            $row = array();
    
            while ($field = $result->fetch_field()) {
                $fields[] = &$row[$field->name];
            }
            
            call_user_func_array(array($stmt, 'bind_result'), $fields);
    
            $dados = array();
            
            while ($stmt->fetch()) {
                $linha = array();
                foreach ($row as $key => $val) {
                    $linha[$key] = $val;
                }
                $dados[] = $linha;
            }
            return json_encode($dados);
        } else {
            return json_encode(array("erro" => "Erro ao executar procedure."));
        }   
    
        $stmt->close();
    } else {
        return json_encode(array("erro" => "Erro na preparação da query."));
    }
    $conn->close();
}

function authUser($conn, $email, $senha) {
    header('Content-Type: application/json');

    $query = "CALL authUser(?, ?)"; // define a query e passa dependencias

    if ($stmt = $conn->prepare($query)) { // Verica se a query esta pronta
        $stmt->bind_param("ss", $email, $senha);
        if ($stmt->execute()) { // Verifica se a execucao resultou em algo
            $result = $stmt->result_metadata(); // pega metadados
    
            $fields = array();
            $row = array();
    
            while ($field = $result->fetch_field()) {
                $fields[] = &$row[$field->name];
            }
            
            call_user_func_array(array($stmt, 'bind_result'), $fields);
    
            $dados = array();
            
            while ($stmt->fetch()) {
                $linha = array();
                foreach ($row as $key => $val) {
                    $linha[$key] = $val;
                }
                $dados[] = $linha;
            }
            return json_encode($dados);
        } else {
            return json_encode(array("erro" => "Erro ao executar procedure."));
        }   
    
        $stmt->close();
    } else {
        return json_encode(array("erro" => "Erro na preparação da query."));
    }
    $conn->close();
}

function getPedidosComanda($conn, $id) {
    header('Content-Type: application/json');
    
    // Executar a procedure
    $query = "CALL pedidosComanda($id)";
    
    if ($stmt = $conn->prepare($query)) {
    
        if ($stmt->execute()) {
            $result = $stmt->result_metadata(); // pega metadados
    
            $fields = array();
            $row = array();
    
            while ($field = $result->fetch_field()) {
                $fields[] = &$row[$field->name];
            }
            
            call_user_func_array(array($stmt, 'bind_result'), $fields);
    
            $dados = array();
            
            while ($stmt->fetch()) {
                $linha = array();
                foreach ($row as $key => $val) {
                    $linha[$key] = $val;
                }
                $dados[] = $linha;
            }
            return json_encode($dados);
        } else {
            return json_encode(array("erro" => "Erro ao executar procedure."));
        }   
    
        $stmt->close();
    } else {
        return json_encode(array("erro" => "Erro na preparação da query."));
    }
    $conn->close();
}


function modificarStatusItemPedido($conn, $pedidoId, $novoStatus) {
    header('Content-Type: application/json');

    $query = "CALL modificarStatusItemPedido(?, ?)"; // define a query e passa dependencias

    if ($stmt = $conn->prepare($query)) { // Verica se a query esta pronta
        $stmt->bind_param("ss", $pedidoId, $novoStatus);
        if ($stmt->execute()) { // Verifica se a execucao resultou em algo
            $result = $stmt->result_metadata(); // pega metadados
    
            $fields = array();
            $row = array();
    
            while ($field = $result->fetch_field()) {
                $fields[] = &$row[$field->name];
            }
            
            call_user_func_array(array($stmt, 'bind_result'), $fields);
    
            $dados = array();
            
            while ($stmt->fetch()) {
                $linha = array();
                foreach ($row as $key => $val) {
                    $linha[$key] = $val;
                }
                $dados[] = $linha;
            }
            return json_encode($dados);
        } else {
            return json_encode(array("erro" => "Erro ao executar procedure."));
        }   
    
        $stmt->close();
    } else {
        return json_encode(array("erro" => "Erro na preparação da query."));
    }
    $conn->close();
}
?> 