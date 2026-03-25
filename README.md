# Lista de Livros

Projeto Laravel de cadastro de livros com Model, View e Controller.

## Como rodar

1. Clone o repositório
git clone https://github.com/baltar/listadelivros.git

2. Instale as dependências
composer install

3. Copie o arquivo de configuração
cp .env.example .env

4. Gere a chave da aplicação
php artisan key:generate

5. Configure o banco de dados no arquivo .env
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=suasenha

6. Rode as migrations
php artisan migrate

7. Inicie o servidor
php artisan serve

8. Acesse no navegador
http://localhost:8000/livros