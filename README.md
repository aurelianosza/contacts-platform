# Lista de contatos

### Oque é?
- Lista de contatos é um projeto simples que permite aos usuários armazenar e gerenciar informações de contato, como nome, número de telefone e endereço de e-mail.

### Funcionalidades
- Ver a lista de contatos
- Adicionar novos contatos
- Editar contatos existentes
- Excluir contatos

### Tecnologias utilizadas
- PHP com Laravel
- HTML
- CSS

### Como usar
1. Clone o repositório para sua máquina local.
2. Utilize o `docker compose up` para iniciar o ambiente de desenvolvimento.
3. Acesse o container de aplicação usando `docker compose exec -i -t php85 sh`.
4. Instale as dependências do Laravel usando `composer install`.
5. Configure o arquivo `.env` com as informações do banco de dados.
6. Execute as migrações para criar as tabelas necessárias no banco de dados usando `php artisan migrate`.
7. Configure o arquivo `/etc/hosts` para apontar o endereço `contacts-platform.local` para o IP local.
8. Acesse a aplicação no navegador usando o endereço `http://contacts-platform.local`.

### Objetivo do projeto

1. O principal objetivo era o estudo de ambiente docker e nginx, além de praticar o desenvolvimento de uma aplicação web simples usando Laravel.
2. O projeto também serve como um exemplo básico de como criar uma aplicação CRUD (Create, Read, Update, Delete) usando Laravel, o que pode ser útil para iniciantes que estão aprendendo a desenvolver aplicações web.

### Contribuição
- Contribuições são bem-vindas! Se você tiver sugestões de melhorias ou quiser adicionar novas funcionalidades, sinta-se à vontade para abrir um pull request.
