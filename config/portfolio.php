<?php

/*
| Todo o conteúdo do portfólio fica aqui. Edite este arquivo para atualizar o site.
*/

return [
    'name' => 'João Pedro Rodrigues',
    'role' => 'Desenvolvedor Full Stack',
    'headline' => 'Desenvolvedor Full Stack com base sólida em back-end e experiência prática em front-end.',
    'summary' => 'Desenvolvo e mantenho aplicações web com Vue, Nuxt, Laravel e MySQL, da interface à integração com o servidor.',
    'email' => 'joaopkrodrigues@gmail.com',
    'github' => 'https://github.com/JoaoPedro24',
    'linkedin' => 'https://www.linkedin.com/in/joao-pedro-keidy/',

    // Os três pilares exibidos em "Sobre".
    'pillars' => [
        [
            'title' => 'Back-End',
            'text' => 'Minha base mais sólida: APIs RESTful, integrações com serviços externos, OAuth, webhooks, jobs e filas, em arquitetura multi-tenant.',
        ],
        [
            'title' => 'Front-End',
            'text' => 'Experiência prática com Vue e Nuxt, da interface à integração com o servidor.',
        ],
        [
            'title' => 'Publicação em produção',
            'text' => 'Também cuido da publicação em produção: deploy em servidores Linux, atualizações e execução de migrations.',
        ],
    ],

    'experience' => '1 ano de experiência profissional',

    'education' => [
        'course' => 'Sistemas para Internet',
        'school' => 'UNIALFA',
    ],

    'facts' => [
        ['value' => '1 ano', 'label' => 'de experiência profissional'],
        ['value' => '3 sites', 'label' => 'profissionais no portfólio'],
        ['value' => 'Full Stack', 'label' => 'da interface ao servidor'],
        ['value' => 'UNIALFA', 'label' => 'Sistemas para Internet'],
    ],

    'process' => [
        ['title' => 'Análise', 'text' => 'Entendo as regras de negócio antes de escrever código.'],
        ['title' => 'Modelagem', 'text' => 'Desenho o banco de dados e o contrato das APIs.'],
        ['title' => 'Implementação', 'text' => 'Construo o back-end e as interfaces, com código organizado.'],
        ['title' => 'Testes', 'text' => 'Valido os fluxos, com PHPUnit no back-end.'],
        ['title' => 'Publicação', 'text' => 'Faço o deploy em Linux, atualizações e migrations.'],
    ],

    'skills' => [
        'Back-End' => ['PHP', 'Laravel', 'APIs RESTful', 'Webhooks', 'OAuth', 'Jobs e Filas'],
        'Front-End' => ['Vue.js', 'Nuxt', 'React.js', 'Next.js', 'TypeScript', 'Tailwind CSS'],
        'Banco de Dados' => ['PostgreSQL', 'MySQL'],
        'Arquitetura' => ['Multi-tenant', 'Clean Architecture', 'Design de APIs'],
        'DevOps e Testes' => ['Linux', 'Deploy', 'Migrations', 'Docker', 'Git', 'GitHub', 'PHPUnit'],
        'Práticas e Métodos' => ['Clean Code', 'SOLID', 'Scrum', 'Kanban'],
    ],

    'work' => [
        [
            'title' => 'Casa Bonita Móveis',
            'context' => 'Realizado na CentrionWeb',
            'description' => 'Site de móveis e decoração com catálogo de produtos, galeria de ambientes, blog, lista de desejos e área para arquitetos.',
            'stack' => ['Catálogo', 'Blog', 'Área restrita'],
            'url' => 'https://lojacasabonitamoveis.com.br/',
            'image' => 'img/casa-bonita.jpg',
        ],
        [
            'title' => 'Cozinharte',
            'context' => 'Realizado na CentrionWeb',
            'description' => 'Loja de eletros para cozinha com catálogo por categoria e marca, favoritos, carrinho, login e atendimento pelo WhatsApp.',
            'stack' => ['Loja virtual', 'Carrinho', 'WhatsApp'],
            'url' => 'https://www.cozinharteeletros.com.br/',
            'image' => 'img/cozinharte.jpg',
        ],
        [
            'title' => 'Ecotransfer',
            'context' => 'Realizado na CentrionWeb',
            'description' => 'Site institucional de uma fabricante de apliques termocolantes, com apresentação de produtos por segmento, vídeos e contato.',
            'stack' => ['Institucional', 'Produtos', 'Contato'],
            'url' => 'https://www.ecotransfer.ind.br/',
            'image' => 'img/ecotransfer.jpg',
        ],
    ],

    'projects' => [
        [
            'title' => 'Sistema de Ordem de Serviços',
            'context' => 'Teste técnico',
            'description' => 'Controle de serviços prestados por funcionários, com autenticação, CRUD com filtros, cálculo de comissão e e-mail na finalização. Feito sem frameworks.',
            'stack' => ['PHP puro', 'MySQL', 'JavaScript'],
            'url' => 'https://github.com/JoaoPedro24/JM_Informatica',
        ],
        [
            'title' => 'Sincronização de API externa',
            'context' => 'Teste técnico',
            'description' => 'Aplicação que consome uma API externa por comando Artisan, persiste os dados e os expõe em um endpoint JSON, com ambiente em Docker.',
            'stack' => ['Laravel', 'Docker', 'REST'],
            'url' => 'https://github.com/JoaoPedro24/Teste-Tecnico-CentrionWeb--Backend-PHP',
        ],
        [
            'title' => 'Corretor de gabaritos',
            'context' => 'Hackathon acadêmico',
            'description' => 'Projeto de hackathon com aplicação Java Spring Boot, app em Flutter e banco MySQL.',
            'stack' => ['Java', 'Flutter', 'MySQL'],
            'url' => 'https://github.com/JoaoPedro24/Hackathon-5-periodo',
        ],
    ],
];
