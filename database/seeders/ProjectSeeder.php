<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::create([
            'title' => 'Sistema de Supermercado',
            'image' => 'images/projects/supermercado.png',
            'description' => 'Sistema web para gerenciamento de supermercado, desenvolvido com funcionalidades de cadastro de produtos, controle de vendas e operações administrativas.',
            'technologies' => [
                'React',
                'JavaScript',
                'TypeScript',
                'Node.js',
                'MySQL',
            ],
            'link' => 'https://supermercado-react.vercel.app/',
            'github' => 'https://github.com/marciodutra/supermercadoReact',
            'active' => true,
            'order' => 1,
        ]);

        Project::create([
            'title' => 'Sistema Escolar',
            'image' => 'images/projects/escolar.png',
            'description' => 'Aplicação para gerenciamento escolar com organização de alunos, informações acadêmicas e processos administrativos.',
            'technologies' => [
                'React',
                'TypeScript',
                'JavaScript',
                'APIs REST',
            ],
            'link' => 'https://sistemaescolar-virid.vercel.app/',
            'github' => 'https://github.com/marciodutra/sistemaescolar',
            'active' => true,
            'order' => 2,
        ]);

        Project::create([
            'title' => 'Crypto Monitor',
            'image' => 'images/projects/crypto.png',
            'description' => 'Aplicação para monitoramento de criptomoedas utilizando integração com APIs externas para apresentação de informações e indicadores.',
            'technologies' => [
                'React',
                'JavaScript',
                'APIs REST',
                'Frontend',
            ],
            'link' => 'https://portal-de-monitoramento-de-criptoat.vercel.app/',
            'github' => 'https://github.com/marciodutra/Portal-de-Monitoramento-de-Criptoativos',
            'active' => true,
            'order' => 3,
        ]);

        Project::create([
            'title' => 'Sistema Hospitalar',
            'image' => 'images/projects/hospitalar.png',
            'description' => 'Sistema desenvolvido para gerenciamento hospitalar, com foco em organização de informações, processos e regras de negócio.',
            'technologies' => [
                'React',
                'Node.js',
                'TypeScript',
                'Banco de Dados',
            ],
            'link' => 'https://sistemahospitalar.vercel.app/',
            'github' => 'https://github.com/marciodutra/sistemahospitalar',
            'active' => true,
            'order' => 4,
        ]);

        Project::create([
            'title' => 'Sistema de Vendas',
            'image' => 'images/projects/vendas.png',
            'description' => 'Sistema comercial para gerenciamento de pedidos, clientes e informações administrativas.',
            'technologies' => [
                'PHP',
                'Laravel',
                'MySQL',
                'Backend',
            ],
            'link' => 'https://diasdacruz.rf.gd/',
            'github' => 'https://github.com/marciodutra/Sistema_De_Pedidos',
            'active' => true,
            'order' => 5,
        ]);

        Project::create([
            'title' => 'Site de imobiliária',
            'image' => 'images/projects/site-imobiliaria.png',
            'description' => 'Site de imobiliária com sistema integrado. Nele o usuário pode escolher um imóvel e falar com o corretor. O corretor pode se logar e cadastrar um imóvel e responder ao usuário.',
            'technologies' => [
                'React',
                'Postegres',
                'Javascript',
                'Bootstrap',
            ],
            'link' => 'https://siteimobiliaria-bay.vercel.app/',
            'github' => 'https://github.com/marciodutra/siteimobiliaria',
            'active' => true,
            'order' => 6,
        ]);
    }
}