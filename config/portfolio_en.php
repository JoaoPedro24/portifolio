<?php

/*
| Versão em inglês do conteúdo. Só entram aqui os campos que mudam;
| o restante vem de config/portfolio.php.
*/

return [
    'role' => 'Full Stack Developer',
    'headline' => 'Full Stack Developer with a solid back-end foundation and hands-on front-end experience.',
    'summary' => 'I build and maintain web applications with Vue, Nuxt, Laravel and MySQL, from the interface to the server integration.',

    'pillars' => [
        ['title' => 'Back-End', 'text' => 'My strongest foundation: RESTful APIs, third-party integrations, OAuth, webhooks, jobs and queues, in a multi-tenant architecture.'],
        ['title' => 'Front-End', 'text' => 'Hands-on experience with Vue and Nuxt, from the interface to the server integration.'],
        ['title' => 'Production releases', 'text' => 'I also handle production releases: deployment to Linux servers, updates and database migrations.'],
    ],

    'facts' => [
        ['value' => '1 year', 'label' => 'of professional experience'],
        ['value' => '3 websites', 'label' => 'professional projects featured'],
        ['value' => 'Full Stack', 'label' => 'from interface to server'],
        ['value' => 'UNIALFA', 'label' => 'Internet Systems'],
    ],

    'process' => [
        ['title' => 'Analysis', 'text' => 'I understand the business rules before writing code.'],
        ['title' => 'Modeling', 'text' => 'I design the database and the API contracts.'],
        ['title' => 'Implementation', 'text' => 'I build the back-end and the interfaces with organized code.'],
        ['title' => 'Testing', 'text' => 'I validate the flows, with PHPUnit on the back-end.'],
        ['title' => 'Release', 'text' => 'I handle Linux deployments, updates and migrations.'],
    ],

    'education' => ['course' => 'Internet Systems', 'school' => 'UNIALFA'],

    'skills' => [
        'Back-End' => ['PHP', 'Laravel', 'RESTful APIs', 'Webhooks', 'OAuth', 'Jobs and Queues'],
        'Front-End' => ['Vue.js', 'Nuxt', 'React.js', 'Next.js', 'TypeScript', 'Tailwind CSS'],
        'Databases' => ['PostgreSQL', 'MySQL'],
        'Architecture' => ['Multi-tenant', 'Clean Architecture', 'API Design'],
        'DevOps and Testing' => ['Linux', 'Deployment', 'Migrations', 'Docker', 'Git', 'GitHub', 'PHPUnit'],
        'Practices and Methods' => ['Clean Code', 'SOLID', 'Scrum', 'Kanban'],
    ],

    // Mesma ordem de config/portfolio.php.
    'work' => [
        ['context' => 'Built at CentrionWeb', 'description' => 'Furniture and decor website with a product catalog, room gallery, blog, wishlist and an area for architects.', 'stack' => ['Catalog', 'Blog', 'Restricted area']],
        ['context' => 'Built at CentrionWeb', 'description' => 'Kitchen appliance store with a catalog by category and brand, favorites, cart, login and WhatsApp support.', 'stack' => ['Online store', 'Cart', 'WhatsApp']],
        ['context' => 'Built at CentrionWeb', 'description' => 'Corporate website for a heat transfer appliqué manufacturer, with products by segment, videos and contact.', 'stack' => ['Corporate', 'Products', 'Contact']],
    ],

    'projects' => [
        ['title' => 'Service Order System', 'context' => 'Technical test', 'description' => 'Tracks services performed by employees, with authentication, filtered CRUD, commission calculation and an email on completion. Built without frameworks.', 'stack' => ['Plain PHP', 'MySQL', 'JavaScript']],
        ['title' => 'External API sync', 'context' => 'Technical test', 'description' => 'Application that consumes an external API through an Artisan command, stores the data and exposes it on a JSON endpoint, running on Docker.'],
        ['title' => 'Answer sheet grader', 'context' => 'University hackathon', 'description' => 'Hackathon project with a Java Spring Boot application, a Flutter app and a MySQL database.'],
    ],
];
