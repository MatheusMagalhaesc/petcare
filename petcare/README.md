# PetCare · API REST em PHP

## Integrantes

* 
* 
* 

## Como rodar

1. Clone o repositório dentro de `htdocs` do XAMPP, de forma que a pasta fique em `htdocs/petcare`.
2. Inicie o **Apache** e o **MySQL** no painel do XAMPP.
3. Rode o script `banco.sql` (pelo phpMyAdmin, aba *Importar*, ou pelo terminal):

```
   mysql -u root < banco.sql
   ```

   O script apaga e recria o banco `petcare` do zero, com os dados de exemplo.

4. A API responde em `http://localhost/petcare/`.
5. Abra o `requisicoes.http` no VS Code com a extensão **REST Client** e execute primeiro o `POST /login`; as demais requisições usam o token devolvido por ele.

## Usuário de teste

* **E-mail:** professor@petcare.com
* **Senha:** petcare123

## Regra para excluir tutores

A chave estrangeira `pets.tutor\_id` usa **`ON DELETE RESTRICT`**: um tutor que ainda tem pets cadastrados **não pode ser excluído**, e a API responde `409` com a mensagem "Tutor possui pets cadastrados e não pode ser excluído".

Justificativa: o histórico de um pet é um dado importante para a clínica e não deve sumir por causa de uma exclusão feita por engano no cadastro do tutor. Para excluir um tutor, é preciso antes transferir os pets para outro tutor (`PUT /pets/{id}`) ou excluí-los (`DELETE /pets/{id}`).



\## Integrantes



\- Matheus Magalhães

\- Jean Almeida

\- Victor Otaviano

