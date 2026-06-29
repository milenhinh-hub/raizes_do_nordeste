let carrinho = [];
let total = 0;

function login(){

    const email = document.getElementById("email").value.trim();
    const senha = document.getElementById("senha").value.trim();
    const mensagem = document.getElementById("mensagem");

    mensagem.innerHTML = "";

    if(email === "" || senha === ""){
        mensagem.style.color = "red";
        mensagem.innerHTML = "Preencha todos os campos.";
        return;
    }

    if(email === "maria123@gmail.com" && senha === "12345678"){
        mensagem.style.color = "green";
        mensagem.innerHTML = "Login realizado com sucesso!";

        setTimeout(function(){
            window.location.href = "home.html";
        }, 1000);

        return;
    }

    mensagem.style.color = "red";
    mensagem.innerHTML = "Email ou senha inválidos.";
}

function adicionar(nome, preco){

    carrinho.push({
        nome:nome,
        preco:preco
    });

    total += preco;

    atualizarCarrinho();
}

function atualizarCarrinho(){

    const lista = document.getElementById("lista");

    if(!lista){
        return;
    }

    lista.innerHTML = "";

    carrinho.forEach(function(item){
        lista.innerHTML += `
            <div class="item">
                <span>${item.nome}</span>
                <span>R$ ${item.preco.toFixed(2)}</span>
            </div>
        `;
    });

    document.getElementById("total").innerText = total.toFixed(2);
}

function finalizar(){

    if(carrinho.length === 0){
        alert("Carrinho vazio.");
        return;
    }

    alert("Pagamento aprovado!\n\nPedido realizado com sucesso!\n\nTotal: R$ " + total.toFixed(2));

    carrinho = [];
    total = 0;

    atualizarCarrinho();
}