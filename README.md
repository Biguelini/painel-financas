# 💰 Painel de Controle de Finanças

Painel de controle financeiro desenvolvido com **React** e **Laravel**, permitindo o gerenciamento simples e intuitivo de **entradas, saídas e saldo total**.  
O objetivo do projeto é praticar integração **full stack**, autenticação JWT e visualização de dados em tempo real com gráficos.

---

## 🚀 Tecnologias

**Frontend**
- React (Vite)
- TailwindCSS
- Axios
- Recharts

**Backend**
- Laravel
- Sanctum ou JWT Auth
- MySQL
- Eloquent ORM

---

## 💡 Funcionalidades

- 🔐 Autenticação de usuários (login e registro)  
- 💸 CRUD completo de transações (entradas e saídas)  
- 📅 Filtro por período (ex: mês atual, último mês)  
- 📊 Gráfico de movimentações financeiras  
- 💰 Cálculo automático de saldo e totais  
- ⚙️ Deploy full stack (Vercel + Render)

---

## 🧠 Objetivo

Esse projeto foi desenvolvido com foco em **praticar e demonstrar habilidades de full stack**, unindo frontend moderno e backend robusto.  
A ideia é mostrar domínio de **integração entre API REST, autenticação e visualização de dados**.

---

## 🖼️ Demonstração (em breve)

_(prints e link do deploy serão adicionados após finalização)_

---

## ⚙️ Como rodar localmente

### Backend (Laravel)
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

### Frontend (React)
```bash
cd frontend
npm install
npm run dev
```
