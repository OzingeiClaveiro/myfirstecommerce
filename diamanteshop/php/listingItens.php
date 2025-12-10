<?php 
    include_once("usersession.php");
    require_once "Conexao.php";
    /* GETTING STOCKS INFORMATION */

   
if (!isset($_GET['Estado'])) {
       
       # code...
       $StockStatus = $conexao->prepare("SELECT*FROM produtos INNER JOIN categorias ON categorias.idCategoria = produtos.idCategoria");
      
          $StockStatus->execute();
         }else{ 
 $Estatu = $_GET['Estado'];
  switch ($Estatu) {
   case 'Em Stock':

                  $StockStatus = $conexao->prepare("SELECT*FROM produtos  INNER JOIN categorias ON categorias.idCategoria = produtos.idCategoria WHERE EstadoAtual = :Estado");
                
                  $StockStatus->bindParam(":Estado",$Estatu);
                     $StockStatus->execute();
         break;

   case 'Em Pratileira':
                     
            $StockStatus = $conexao->prepare("SELECT*FROM produtos INNER JOIN categorias ON categorias.idCategoria = produtos.idCategoria WHERE EstadoAtual = :Estado");
          
            $StockStatus->bindParam(":Estado",$Estatu);
            $StockStatus->execute();
            
         break;
   
   case 'Esgotado':
               
               $StockStatus = $conexao->prepare("SELECT*FROM produtos INNER JOIN categorias ON categorias.idCategoria = produtos.idCategoria WHERE EstadoAtual = :Estado");
             
               $StockStatus->bindParam(":Estado",$Estatu);
               $StockStatus->execute();
         break;
      default:
      echo "Estoque não Existente";
         break;
   }
       
      }
      
try {

   if (isset($_GET['idProduto'])) {
      # PEGANDO DETALHES DE UM PRODUTO CADASTRADO NO ESTOQUE
      $idProduto = $_GET['idProduto'];

 $ProductDetails = $conexao->prepare("SELECT*FROM produtos INNER JOIN
  pedidos_itens ON pedidos_itens.idProdutos = produtos.idProduto JOIN pedidos ON 
  pedidos.idPedido = pedidos_itens.idPedidos JOIN categorias ON categorias.idCategoria = produtos.idCategoria
                                     WHERE idProduto = :idProduto");
      $ProductDetails->bindParam(":idProduto",$idProduto);
      $ProductDetails->execute();
      
   }


#PEGANDO LISTAS DE PEDEIDOS 


 if (!isset($_GET['pedido'])) {
       
       # code...
       $PedidosStatus = $conexao->prepare("SELECT*FROM pedidos ORDER BY idPedido ASC");
      
          $PedidosStatus->execute();
         }else{ 
 $EstatuP = $_GET['pedido'];
  switch ($EstatuP) {
   case 'Pago':

                  $PedidosStatus = $conexao->prepare("SELECT*FROM pedidos INNER JOIN pedidos_itens ON
                  pedidos_itens.idPedidos = pedidos.idPedido JOIN produtos ON produtos.idProduto = pedidos_itens.idProdutos  WHERE EstatusPedido = :pedido");
                
                $PedidosStatus->bindParam(":pedido",$EstatuP);
                     $PedidosStatus->execute();
         break;

   case 'Pendente':
                     
            $PedidosStatus = $conexao->prepare("SELECT*FROM pedidos INNER JOIN pedidos_itens ON
            pedidos_itens.idPedidos = pedidos.idPedido JOIN produtos ON produtos.idProduto = pedidos_itens.idProdutos  WHERE EstatusPedido = :pedido");
          
            $PedidosStatus->bindParam(":pedido",$EstatuP);
            $PedidosStatus->execute();
            
         break;
   
   case 'Cancelado':
               
               $PedidosStatus = $conexao->prepare("SELECT*FROM produtos JOIN produtos ON produtos.idProduto = pedidos_itens.idProdutos 
            WHERE EstatusPedido = :pedido");
             
               $PedidosStatus->bindParam(":pedido",$EstatuP);
               $PedidosStatus->execute();
         break;
      default:
      echo "Estoque não Existente";
         break;
   }
       
      }

 } catch (\PDOException $e) {
   die("Erro ao listar dados devido a " . $e->getMessage());
}

?>