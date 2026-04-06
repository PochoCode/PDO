<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagina de Cadastro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="container bg-black">
<div   class="container my-4 border p-4 rounded border border-black bg-secondary-subtle mb-3 "     id="Cadastro" >
    <h1 class="text-center">Cadastrar Cliente</h1>
    <form id="formularioCliente" method="POST" action="Registro.php">
        <div id="formulario"></div>
        <button type="button" class="btn btn-dark" onclick="salvarCliente()">Salvar Cliente</button>
        <button type="submit" class="btn btn-info">Enviar</button>
    </form>
</div>
<div id="consulta" class="container text-center my-4 border p-4 rounded border border-black bg-secondary-subtle ">
    <form method="POST" action="consultar.php">
    
    <h1>Consultar cliente</h1>
    <div>
    <input type="text" id="cpf" name="cpf" placeholder="CPF" class="form-control "><br>
    </div>
    <button type="submit" class="btn btn-secondary" >Consultar Cliente</button>
</form>
</div>

    <script>
        let clientes = [];
        let i = 0;


        function renderForm() {
            document.getElementById("formulario").innerHTML = `
                <h3 class="text-center">Cliente ${i + 1}</h3>
                Nome:<input type="text" id="nome" class="form-control"><br>
                Email: <input type="email" id="email" class="form-control"><br>
                CPF: <input type="text" id="cpfInput" class="form-control"><br>
                Data de Nascimento: <input type="date" id="dataNascimento" class="form-control"><br>
                Idade: <input type="number" id="idade" class="form-control"><br>
            `;
        }

        function salvarCliente() {
            let nome = document.getElementById("nome").value;
            let email = document.getElementById("email").value;
            let cpf = document.getElementById("cpfInput").value;
            let dataNascimento = document.getElementById("dataNascimento").value;
            let idade = document.getElementById("idade").value;

            clientes.push({
                nome: nome,
                email: email,
                cpf: cpf,
                dataNascimento: dataNascimento,
                idade: idade
            });
            i++;
            renderForm();
        
        }

        function consultarCliente() {
            let cpf = document.getElementById("cpf").value;

            fetch("consultar.php" ,{
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: `cpf=${cpf}`
            })
            .then(res => res.text())
            .then(data => {
                alert(data);
            });
            


        }
        document.getElementById("formularioCliente").addEventListener("submit", function(e) {
            let nome = document.getElementById("nome").value;
            let form = document.getElementById("formularioCliente");

            if (nome) { 
                let email = document.getElementById("email").value;
                let cpf = document.getElementById("cpfInput").value;
                let dataNascimento = document.getElementById("dataNascimento").value;
                let idade = document.getElementById("idade").value;

                clientes.push({
                nome: nome,
                email: email,
                cpf: cpf,
                dataNascimento: dataNascimento,
                idade: idade
            });

            }
            if (clientes.length === 0) {
                alert("Adicione pelo menos um cliente!");
                e.preventDefault();
                return;
            }
            clientes.forEach((cliente, index) => {
                let inputNome = document.createElement("input");
                inputNome.type = "hidden";
                inputNome.name = `clientes[${index}][nome]`;
                inputNome.value = cliente.nome;
                form.appendChild(inputNome);

                // Email
                let inputEmail = document.createElement("input");
                inputEmail.type = "hidden";
                inputEmail.name = `clientes[${index}][email]`;
                inputEmail.value = cliente.email;
                form.appendChild(inputEmail);

                // CPF
                let inputCpf = document.createElement("input");
                inputCpf.type = "hidden";
                inputCpf.name = `clientes[${index}][cpf]`;
                inputCpf.value = cliente.cpf;
                form.appendChild(inputCpf);

                // Data de Nascimento
                let inputDataNascimento = document.createElement("input");
                inputDataNascimento.type = "hidden";
                inputDataNascimento.name = `clientes[${index}][dataNascimento]`;
                inputDataNascimento.value = cliente.dataNascimento;
                form.appendChild(inputDataNascimento);

                // Idade
                let inputIdade = document.createElement("input");
                inputIdade.type = "hidden";
                inputIdade.name = `clientes[${index}][idade]`;
                inputIdade.value = cliente.idade;
                form.appendChild(inputIdade);
                

        });
        });
        renderForm();


            
        
        
    </script>
</body>
</html>