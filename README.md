# PoolTracker - Sistema de Gestão de Piscina Municipal

Sistema completo de gestão e monitorização em tempo real para piscinas municipais, desenvolvido como projeto académico para uso pessoal. O projeto foi desenvolvido com foco na compatibilidade com planos de hosting partilhado (Hostinger), utilizando tecnologias que não requerem VPS ou configurações avançadas.

🌐 **Live Demo:** [https://darkslateblue-curlew-572595.hostingersite.com/](https://darkslateblue-curlew-572595.hostingersite.com/)

## 📋 Índice

- [Características](#-características)
- [Stack Tecnológica](#-stack-tecnológica)
- [Estrutura do Projeto](#-estrutura-do-projeto)
- [Funcionalidades Implementadas](#-funcionalidades-implementadas)
- [Boas Práticas de Programação](#-boas-práticas-de-programação)
- [Instalação](#-instalação)
- [Configuração](#-configuração)
- [Deploy](#-deploy)
- [Estrutura da Base de Dados](#-estrutura-da-base-de-dados)

## ✨ Características

### Página Pública
- **Monitorização em Tempo Real**: Visualização da lotação atual da piscina
- **Informação Meteorológica**: Integração com Open-Meteo API para condições climáticas
- **Qualidade da Água**: Exibição de métricas de pH e temperatura para ambas as piscinas (crianças e adultos)
- **Estado de Limpeza**: Última limpeza registada de balneários e WC
- **Trabalhadores Ativos**: Visualização de trabalhadores em turno
- **Design Responsivo**: Interface otimizada para dispositivos móveis e desktop

### Painel Administrativo
- **Dashboard Completo**: Visão geral do estado da piscina, lotação, meteorologia e trabalhadores ativos
- **Gestão de Trabalhadores**: CRUD completo com sistema de turnos (manhã/tarde)
- **Controlo de Qualidade da Água**: Registo e histórico de medições de pH e temperatura
- **Gestão de Limpezas**: Registo de limpezas de balneários e WC
- **Relatórios e Estatísticas**: 
  - Fluxo de visitantes com gráficos
  - Contagem de turnos por trabalhador
  - Relatórios diários automáticos
- **Lista de Compras**: Gestão de produtos necessários (bar, limpeza, qualidade)
- **Sistema de Turnos**: 
  - Turnos manhã (9h-14h) e tarde (14h-19h)
  - Auto-desativação quando a piscina fecha
  - Contagem de turnos para relatórios

## 🛠 Stack Tecnológica

### Backend
- **PHP 8.x** (Pure PHP, sem frameworks)
- **MySQL/MariaDB** - Base de dados relacional
- **PDO** - Para acesso seguro à base de dados
- **RESTful API** - Arquitetura de API REST

### Frontend
- **React 18** - Biblioteca JavaScript para interfaces
- **Vite** - Build tool e dev server
- **TailwindCSS** - Framework CSS utility-first
- **Recharts** - Biblioteca para gráficos e visualizações
- **Shadcn/ui** - Componentes UI modernos e acessíveis
- **React Hot Toast** - Sistema de notificações
- **Lucide React** - Ícones modernos

### APIs Externas
- **Open-Meteo API** - Dados meteorológicos

### Hosting
- **Hostinger Shared Hosting** - Compatível com planos básicos sem VPS

## 📁 Estrutura do Projeto

```
pooltrackerfinal/
├── backend/
│   ├── app/
│   │   ├── Controllers/      # Controladores da API
│   │   ├── Models/           # Modelos de dados
│   │   ├── Services/         # Lógica de negócio
│   │   └── Middleware/       # Middleware de autenticação
│   ├── config/               # Configurações (DB, CORS, etc.)
│   └── public/               # Entry point da API (index.php)
├── frontend/
│   ├── src/
│   │   ├── components/       # Componentes React reutilizáveis
│   │   ├── pages/            # Páginas (pública e admin)
│   │   └── lib/              # Utilitários
│   └── dist/                 # Build de produção
├── database/
│   ├── schema.sql            # Schema inicial
│   ├── schema_extended.sql   # Tabelas estendidas
│   └── schema_complete.sql   # Schema completo e atualizado
└── README.md
```

## 🎯 Funcionalidades Implementadas

### Core Features
- ✅ Sistema de lotação em tempo real
- ✅ Controlo de abertura/fechamento da piscina
- ✅ Integração meteorológica
- ✅ Sistema de autenticação (PIN + API Key)

### Gestão de Trabalhadores
- ✅ CRUD completo (Criar, Ler, Atualizar, Eliminar)
- ✅ Sistema de turnos (manhã/tarde)
- ✅ Filtros por cargo
- ✅ Auto-desativação ao fechar piscina
- ✅ Contagem de turnos para relatórios

### Qualidade da Água
- ✅ Registo de medições (pH e temperatura)
- ✅ Distinção por piscina (crianças/adultos)
- ✅ Histórico com gráficos
- ✅ Exibição na página pública

### Limpezas
- ✅ Registo de limpezas (balneários/WC)
- ✅ Exibição da última limpeza na página pública

### Relatórios
- ✅ Relatórios diários automáticos
- ✅ Gráficos de fluxo de visitantes
- ✅ Estatísticas de turnos por trabalhador
- ✅ Filtros por período

### Lista de Compras
- ✅ CRUD completo
- ✅ Filtros por categoria (bar/limpeza/qualidade)

### UI/UX
- ✅ Design dark mode minimalista
- ✅ Totalmente responsivo (mobile-first)
- ✅ Componentes Shadcn/ui
- ✅ Notificações com React Hot Toast
- ✅ Gráficos interativos com Recharts

## 💡 Boas Práticas de Programação

### Backend (PHP)
- **Separação de Responsabilidades**: Arquitetura MVC (Models, Controllers, Services)
- **Prepared Statements**: Uso de PDO para prevenir SQL injection
- **Error Handling**: Tratamento adequado de erros e exceções
- **CORS Configuration**: Configuração adequada para requisições cross-origin
- **Middleware Pattern**: Autenticação centralizada via middleware
- **RESTful Design**: Endpoints seguindo convenções REST
- **Code Organization**: Estrutura modular e organizada

### Frontend (React)
- **Component Composition**: Componentes reutilizáveis e modulares
- **Custom Hooks**: Lógica reutilizável extraída para hooks
- **State Management**: Uso adequado de useState e useEffect
- **Error Boundaries**: Tratamento de erros em componentes
- **Performance**: Lazy loading e otimizações de renderização
- **Accessibility**: Componentes acessíveis (Shadcn/ui)
- **Responsive Design**: Mobile-first approach

### Segurança
- **Environment Variables**: Credenciais em ficheiros .env (não commitados)
- **API Key Authentication**: Proteção de endpoints administrativos
- **Input Validation**: Validação de dados no backend
- **SQL Injection Prevention**: Prepared statements
- **XSS Prevention**: Sanitização de inputs

### Base de Dados
- **Normalização**: Estrutura normalizada e eficiente
- **Índices**: Índices apropriados para performance
- **Foreign Keys**: Integridade referencial
- **Migrations**: Scripts SQL idempotentes

## 🚀 Instalação

### Pré-requisitos
- PHP 8.0 ou superior
- MySQL/MariaDB 5.7 ou superior
- Node.js 18+ e npm
- Servidor web (Apache/Nginx) ou hosting compatível

### Passos

1. **Clone o repositório**
```bash
git clone https://github.com/ricardoguimaraes2021/PoolTracker_Online.git
cd PoolTracker_Online
```

2. **Configurar Backend**
```bash
cd backend/config
cp config.example.php config.php
# Editar config.php com as credenciais da base de dados
```

3. **Configurar Base de Dados**
```bash
# Executar o script SQL completo
mysql -u usuario -p nome_database < database/schema_complete.sql
```

4. **Configurar Frontend**
```bash
cd frontend
npm install
cp .env.example .env
# Editar .env com as variáveis necessárias
```

5. **Build do Frontend**
```bash
npm run build
```

## ⚙️ Configuração

### Variáveis de Ambiente (Frontend)
```env
VITE_API_URL=https://seu-dominio.com
VITE_ADMIN_PIN=seu_pin_secreto
VITE_ADMIN_API_KEY=sua_api_key_secreta
```

### Configuração Backend (config.php)
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'nome_database');
define('DB_USER', 'usuario');
define('DB_PASS', 'password');
define('ADMIN_API_KEY', 'sua_api_key');
define('CORS_ALLOWED_ORIGINS', 'https://seu-dominio.com');
```

## 📦 Deploy

### Hostinger Shared Hosting

1. **Upload Backend**
   - Upload da pasta `backend/` para `public_html/api/`
   - Garantir que `config.php` não é commitado (já no .gitignore)

2. **Upload Frontend**
   - Upload do conteúdo de `frontend/dist/` para `public_html/`
   - Upload de `frontend/public_html.htaccess` como `.htaccess` na raiz

3. **Configurar Base de Dados**
   - Criar base de dados no painel Hostinger
   - Executar `database/schema_complete.sql`

4. **Permissões**
   - Garantir permissões de escrita na pasta `cache/`

Ver `DEPLOY.md` para instruções detalhadas.

## 🗄️ Estrutura da Base de Dados

### Tabelas Principais
- `pool_status` - Estado atual da piscina
- `workers` - Trabalhadores
- `active_workers` - Turnos ativos (com shift_type)
- `daily_visitors` - Visitantes diários
- `water_quality` - Métricas de qualidade da água
- `cleanings` - Registo de limpezas
- `daily_reports` - Relatórios diários
- `shopping_list` - Lista de compras

Ver `database/schema_complete.sql` para estrutura completa.

## 📝 Notas do Projeto

Este é um projeto académico desenvolvido para uso pessoal. A escolha da stack tecnológica (PHP puro + React) foi feita para garantir compatibilidade com planos de hosting partilhado da Hostinger, sem necessidade de VPS ou configurações avançadas.

### Decisões de Design
- **PHP Puro**: Evita dependências de Composer não disponíveis no plano básico
- **React + Vite**: Build moderno e eficiente
- **RESTful API**: Arquitetura escalável e manutenível
- **Mobile-First**: Prioridade à experiência mobile

## 👤 Autor

**Ricardo Guimarães**
- GitHub: [@ricardoguimaraes2021](https://github.com/ricardoguimaraes2021)

## 📄 Licença

Este projeto é de uso pessoal e académico.

---

**Desenvolvido com ❤️ para a Piscina Municipal da Sobreposta**
