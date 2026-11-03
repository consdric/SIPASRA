<?php

use App\Models\Ticket;
use App\Models\User;
use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;
use Spatie\Permission\Models\Role;

// Home
Breadcrumbs::for('home', function (BreadcrumbTrail $trail) {
    $trail->push('Home', route('dashboard'));
});

// Home > Dashboard
Breadcrumbs::for('dashboard', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push('Dashboard', route('dashboard'));
});

// Home > Dashboard > Tiket Pengaduan
Breadcrumbs::for('tickets.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push('Pengaduan Sarpras', route('tickets.index'));
});

// Home > Dashboard > Tiket Pengaduan > Buat Tiket
Breadcrumbs::for('tickets.create', function (BreadcrumbTrail $trail) {
    $trail->parent('tickets.index');
    $trail->push('Buat Tiket Pengaduan', route('tickets.create'));
});

// Home > Dashboard > Tiket Pengaduan > [Nomor Tiket]
Breadcrumbs::for('tickets.show', function (BreadcrumbTrail $trail, Ticket $ticket) {
    $trail->parent('tickets.index');
    $trail->push($ticket->ticket_number, route('tickets.show', $ticket));
});

// Home > Dashboard > Laporan
Breadcrumbs::for('reports.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push('Laporan Pengaduan', route('reports.index'));
});

// Home > Dashboard > Master Data > Gedung
Breadcrumbs::for('master.buildings.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push('Master Gedung', route('master.buildings.index'));
});

// Home > Dashboard > Master Data > Ruangan
Breadcrumbs::for('master.rooms.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push('Master Ruangan', route('master.rooms.index'));
});

// Home > Dashboard > Master Data > Jenis Fasilitas
Breadcrumbs::for('master.facility-types.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push('Master Fasilitas', route('master.facility-types.index'));
});

// Home > Dashboard > Profil
Breadcrumbs::for('profile.edit', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push('Profil Saya', route('profile.edit'));
});

// Home > Dashboard > User Management
Breadcrumbs::for('user-management.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push('User Management', route('user-management.users.index'));
});

// Home > Dashboard > User Management > Users
Breadcrumbs::for('user-management.users.index', function (BreadcrumbTrail $trail) {
    $trail->parent('user-management.index');
    $trail->push('Users', route('user-management.users.index'));
});

// Home > Dashboard > User Management > Users > [User]
Breadcrumbs::for('user-management.users.show', function (BreadcrumbTrail $trail, User $user) {
    $trail->parent('user-management.users.index');
    $trail->push(ucwords($user->name), route('user-management.users.show', $user));
});

// Home > Dashboard > User Management > Roles
Breadcrumbs::for('user-management.roles.index', function (BreadcrumbTrail $trail) {
    $trail->parent('user-management.index');
    $trail->push('Roles', route('user-management.roles.index'));
});

// Home > Dashboard > User Management > Roles > [Role]
Breadcrumbs::for('user-management.roles.show', function (BreadcrumbTrail $trail, Role $role) {
    $trail->parent('user-management.roles.index');
    $trail->push(ucwords($role->name), route('user-management.roles.show', $role));
});

// Home > Dashboard > User Management > Permission
Breadcrumbs::for('user-management.permissions.index', function (BreadcrumbTrail $trail) {
    $trail->parent('user-management.index');
    $trail->push('Permissions', route('user-management.permissions.index'));
});
