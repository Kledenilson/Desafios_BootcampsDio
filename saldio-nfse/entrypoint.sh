#!/bin/sh
set -e

# Se estivermos montando um volume local (bind mount) do host no /app,
# a pasta vendor/ pode nao estar presente no primeiro 'docker compose up'.
# Vamos garantir que as dependencias do PHP estejam instaladas.
if [ ! -d "vendor" ]; then
    echo "Pasta 'vendor' nao encontrada. Instalando dependencias do Composer..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

# Garantir dependencias do Node
if [ ! -d "node_modules" ]; then
    echo "Pasta 'node_modules' nao encontrada. Instalando dependencias do NPM..."
    npm install
fi

# Iniciar o servidor de desenvolvimento do Vite em segundo plano para o HMR/compilacao
if [ ! -f "public/build/manifest.json" ]; then
    echo "Compilando assets com Vite em segundo plano..."
    npm run dev &
fi

# Garantir existencia do banco SQLite
if [ ! -f "database/database.sqlite" ]; then
    echo "Criando o arquivo de banco de dados SQLite..."
    touch database/database.sqlite
    chmod 777 database/database.sqlite
fi

# Garantir que as permissoes estejam corretas nas pastas de storage/cache
mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache bootstrap/cache
chmod -R 777 storage bootstrap/cache database/database.sqlite || true

# Executar migricoes e seeders se a tabela principal nao existir
echo "Verificando tabelas de banco de dados..."
php artisan migrate --force

# Verificar se ha registros de MEI, se nao houver, roda o seeder
MEI_COUNT=$(php -r "
    try {
        require 'vendor/autoload.php';
        \$app = require 'bootstrap/app.php';
        \$kernel = \$app->make(Illuminate\Contracts\Console\Kernel::class);
        \$kernel->bootstrap();
        echo \App\Models\Mei::count();
    } catch (\Throwable \$e) {
        echo 0;
    }
")

if [ "$MEI_COUNT" -eq 0 ]; then
    echo "Nenhum MEI cadastrado. Semeando banco de dados..."
    php artisan db:seed --force
fi

echo "Iniciando comando principal..."
exec "$@"
