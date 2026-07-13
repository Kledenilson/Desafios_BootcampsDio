# Saldio NFS-e 🚀
> Emissor de Nota Fiscal de Serviço Eletrônica Nacional para MEIs com Laravel 12, FrankenPHP, Octane e Vite.

Uma plataforma completa de emissão de Notas Fiscais de Serviço Eletrônicas (NFS-e) no padrão nacional, especialmente desenhada e otimizada para Microempreendedores Individuais (MEIs). O visual e a experiência do usuário foram inspirados na identidade visual moderna do [Saldio](https://saldio.com.br).

---

## ✨ Funcionalidades Principais

- **📊 Painel de Monitoramento do MEI (Dashboard):**
  - Acompanhamento em tempo real do faturamento acumulado no ano-calendário.
  - Alerta visual do teto limite do MEI (**R$ 81.000,00**).
  - Cálculo de média mensal de faturamento.
  - **Previsão de Estouro de Limite:** Algoritmo preditivo que projeta, baseado na média atual, o mês exato em que o empreendedor ultrapassará o limite anual estabelecido por lei.

- **⚡ Emissor Simplificado de NFS-e:**
  - Emissão rápida focada na facilidade de uso para prestadores de serviços MEI.
  - Preenchimento rápido dos dados do tomador do serviço (CNPJ/CPF, Razão Social, E-mail, Telefone).
  - Seleção inteligente de códigos de serviço nacionais (ex: Licenciamento de Programas, Suporte Técnico, Consultoria de TI, Promoção de Vendas, etc.).

- **📝 Geração de DPS, XML e JSON:**
  - Geração completa da Declaração de Prestação de Serviços (DPS).
  - Integração mockada com assinatura e autorização realística do Portal Nacional da NFS-e.
  - Download imediato do **XML assinado** e do **JSON de retorno** de autorização com chaves de acesso únicas e protocolos gerados dinamicamente.

- **🖨️ DANFSE Impressível (Layout Oficial):**
  - Visualização completa da Nota Fiscal de Serviço Eletrônica baseada na formatação oficial da Receita Federal / Portal Nacional.
  - CSS customizado para impressão facilitada (pressione `Ctrl + P` para gerar o PDF ou imprimir diretamente sem botões ou menus flutuantes).
  - Marca d'água dinâmica sinalizando se a nota está ativa ou **CANCELADA**.
  - Geração dinâmica de QR Code de validação.

- **⚙️ Configurações do Perfil MEI:**
  - Gerenciamento simplificado dos dados cadastrais do MEI (CNPJ, Razão Social, Telefone, E-mail) para personalização dos emissores das notas fiscais.

---

## 🛠️ Tecnologias Utilizadas

- **Framework:** [Laravel 12.x](https://laravel.com/) (Estável com a estrutura moderna de rotas e configurações).
- **Servidor & Performance:** [Laravel Octane](https://laravel.com/docs/11.x/octane) rodando sobre o motor ultraveloz **[FrankenPHP](https://frankenphp.dev/)** para o processamento de requisições em tempo real.
- **Frontend Core:** [Vite](https://vite.dev/) com o novo **[Tailwind CSS v4](https://tailwindcss.com/)** utilizando variáveis de tema integradas e compiladas nativamente.
- **Banco de Dados:** SQLite (com migrations e seeders configurados para alimentar o dashboard imediatamente com faturamento multi-mensal fictício).
- **Ambiente de Desenvolvimento:** Dockerizado com Multi-stage Building e Watcher automático de arquivos.

---

## 🎨 Identidade Visual (Estilo Saldio)

O design da aplicação utiliza as variáveis de cor e fontes mapeadas diretamente do site oficial do Saldio:
- **Verde Saldio:** `#0FA06B` (cor primária)
- **Verde Névoa:** `#CFE9DD` (variações de fundo e botões leves)
- **Grafite:** `#11241D` (textos, cabeçalhos e seções de contraste)
- **Névoa:** `#F1F6F3` (fundo limpo de telas e seções)
- **Fontes:** *Plus Jakarta Sans* para cabeçalhos marcantes e *Inter* para excelente legibilidade de corpo de texto.

---

## 🚀 Como Executar o Projeto

Certifique-se de que você possui o **Docker** e o **Docker Compose** instalados em sua máquina.

### Passos Rápidos

1. **Clonar o Repositório:**
   ```bash
   git clone https://github.com/Kledenilson/Desafios_BootcampsDio.git
   cd Desafios_BootcampsDio/saldio-nfse
   ```

2. **Preparar as Variáveis de Ambiente:**
   ```bash
   cp .env.example .env
   ```

3. **Subir os Contêineres Docker:**
   Execute o Docker Compose para baixar a imagem do FrankenPHP, instalar as dependências de backend/frontend e iniciar o servidor Octane em modo de desenvolvimento (com Watcher ativo):
   ```bash
   docker compose up --build -d
   ```

4. **Configurar a Aplicação (Primeira vez):**
   Execute o script de inicialização para rodar as migrations do SQLite e criar o faturamento histórico através dos seeders:
   ```bash
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate:fresh --seed
   ```

5. **Acessar a Aplicação:**
   - **Interface Web:** Abra seu navegador em `http://localhost:8000`.
   - **Vite Dev Server (Assets):** Rodando internamente na porta `5173`.

---

## 🧪 Suíte de Testes

A aplicação conta com uma cobertura robusta de testes unitários e de integração desenvolvidos no PHPUnit/Pest cobrindo:
- Lógica de previsão de estouro do MEI.
- Geração da estrutura de payload e cálculo de alíquota do NFS-e.
- Fluxo completo de emissão, cancelamento e downloads de XML/JSON de notas fiscais.

Para rodar os testes:
```bash
docker compose exec app php artisan test
```

---

## 📂 Estrutura de Diretórios Relevante

```text
saldio-nfse/
├── app/
│   ├── Http/Controllers/   # Controles de Home, MEI e NFS-e
│   ├── Models/             # Modelos Mei.php e Nfse.php com lógica integrada
│   └── Services/           # NfseNationalService (Geração de DPS/XML/JSON e assinatura)
├── database/
│   ├── migrations/         # Schemas do Banco de Dados
│   └── seeders/            # DatabaseSeeder populando histórico do MEI
├── resources/
│   ├── css/app.css         # Configurações de tema do Tailwind CSS v4 (@theme)
│   └── views/              # Telas com o design inspirado na Saldio
├── tests/                  # Testes Unitários e de Integração (Feature)
├── Dockerfile              # Dockerfile contendo FrankenPHP, PHP 8.3 e Node.js
└── docker-compose.yml      # Orquestração do contêiner e rede de desenvolvimento
```

---

*Desenvolvido com carinho para simplificar a vida do MEI brasileiro, combinando o design moderno do Saldio com a tecnologia de ponta do ecossistema Laravel.* ✨
