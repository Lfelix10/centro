<?php
return [
    [
        'method' => 'GET',
        'path' => '/',
        'handler' => 'VisitanteController@index',
        'middleware' => null
    ],
    [
        'method' => 'GET',
        'path' => '/sobre',
        'handler' => 'VisitanteController@sobre',
        'middleware' => null
    ],
    [
        'method' => 'GET',
        'path' => '/contato',
        'handler' => 'VisitanteController@contato',
        'middleware' => null
    ],
[
        'method' => 'POST',
        'path' => '/contato',
        'handler' => 'VisitanteController@contato',
        'middleware' => null
    ],
    [
        'method' => 'GET',
        'path' => '/disciplinas',
        'handler' => 'VisitanteController@disciplinas',
        'middleware' => null
    ],
    [
        'method' => 'GET',
        'path' => '/error404',
        'handler' => 'VisitanteController@error404',
        'middleware' => null
    ],
    [
        'method' => 'GET',
        'path' => '/register',
        'handler' => 'VisitanteController@register',
        'middleware' => null
    ],
    [
        'method' => 'GET',
        'path' => '/login',
        'handler' => 'AuthController@showLogin',
        'middleware' => null
    ],
    [
        'method' => 'POST',
        'path' => '/login',
        'handler' => 'AuthController@login',
        'middleware' => null
    ],
    [
        'method' => 'GET',
        'path' => '/logout',
        'handler' => 'AuthController@logout',
        'middleware' => null
    ],

    [
        'method' => 'POST',
        'path' => '/register',
        'handler' => 'VisitanteController@register',
        'middleware' => null
    ],
    [
        'method' => 'GET',
        'path' => '/admin',
        'handler' => 'AdminController@index',
        'middleware' => 'isAdmin'
    ],
    [
        'method' => 'GET',
        'path' => '/admin/usuarios',
        'handler' => 'AdminController@listarUsuarios',
        'middleware' => 'isAdmin'
    ],
    [
        'method' => 'GET',
        'path' => '/admin/usuarios/novo',
        'handler' => 'AdminController@novoUsuario',
        'middleware' => 'isAdmin'
    ],
    [
        'method' => 'POST',
        'path' => '/admin/usuarios/novo',
        'handler' => 'AdminController@novoUsuario',
        'middleware' => 'isAdmin'
    ],
    [
        'method' => 'GET',
        'path' => '/admin/usuarios/:id/editar',
        'handler' => 'AdminController@editarUsuario',
        'middleware' => 'isAdmin'
    ],
    [
        'method' => 'POST',
        'path' => '/admin/usuarios/:id',
        'handler' => 'AdminController@atualizarUsuario',
        'middleware' => 'isAdmin'
    ],
    [
        'method' => 'POST',
        'path' => '/admin/usuarios/:id/excluir',
        'handler' => 'AdminController@excluirUsuario',
        'middleware' => 'isAdmin'
    ],
    [
        'method' => 'GET',
        'path' => '/professor/materiais',
        'handler' => 'ProfessorController@listarMateriais',
        'middleware' => 'isProfessor'
    ],
    [
        'method' => 'GET',
        'path' => '/professor/materiais/novo',
        'handler' => 'ProfessorController@novoMaterial',
        'middleware' => 'isProfessor'
    ],
    [
        'method' => 'POST',
        'path' => '/professor/materiais',
        'handler' => 'ProfessorController@criarMaterial',
        'middleware' => 'isProfessor'
    ],
    [
        'method' => 'GET',
        'path' => '/aluno/disciplinas',
        'handler' => 'AlunoController@listarDisciplinas',
        'middleware' => 'isAluno'
    ],
    [
        'method' => 'GET',
        'path' => '/aluno/disciplinas/:id',
        'handler' => 'AlunoController@verDisciplina',
        'middleware' => 'isAluno'
    ],
];