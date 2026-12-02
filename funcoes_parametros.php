//Declarando a função e entre parênteses vai ser o parametro, por onde vai ser colocado um valor 
function velocidadeMaxima($vel){
    
    
    //Verificação do parametro, precisa ser int
    if(is_int($vel)){
        echo "O carro atinge a velocidade máxima de $vel Km/h <br>";
    }else{
        echo "Erro, valor fora do padrão esperado.";
    }
    
    
}
//Chamando a função e definindo o valor que será armazenada nela
velocidadeMaxima(250);

$velocidade = 300;

//Usando o valor de uma variável como parametro para a função
velocidadeMaxima($velocidade);

//Função com mais de um parametro
function descreverAnimal($nome,$raca){
        echo "O $nome é da raça: $raca <br>";
        echo "Erro, valor fora do padrão esperado.";
    
}

descreverAnimal("cachorro", "cachorro");