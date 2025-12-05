<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251204221500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create carreras_academicas and usuarios tables with initial data';
    }

    public function up(Schema $schema): void
    {
        // Create carreras_academicas table
        $this->addSql('CREATE TABLE IF NOT EXISTS carreras_academicas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(25) NOT NULL,
            numCreditos INT NOT NULL,
            numAsignaturas INT NOT NULL,
            numSemestres INT NOT NULL,
            nivelFormacion VARCHAR(25) NOT NULL,
            titulo VARCHAR(25) NOT NULL,
            valorsemestre DOUBLE NOT NULL,
            universidad VARCHAR(25) NOT NULL,
            esAcreditada BOOLEAN NOT NULL,
            perfiles VARCHAR(25) NOT NULL,
            areaConocmiento VARCHAR(25) NOT NULL
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        // Create usuarios table
        $this->addSql('CREATE TABLE IF NOT EXISTS usuarios (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(25) NOT NULL,
            email VARCHAR(25) NOT NULL UNIQUE,
            contraseña VARCHAR(255) NOT NULL,
            id_carrera INT,
            FOREIGN KEY (id_carrera) REFERENCES carreras_academicas(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        // Insert initial carreras data
        $this->addSql("INSERT INTO carreras_academicas (nombre, numCreditos, numAsignaturas, numSemestres, nivelFormacion, titulo, valorsemestre, universidad, esAcreditada, perfiles, areaConocmiento) VALUES 
            ('Ingenierias Sistemas', 61, 35, 10, 'Profesional', 'Ingeniero de Sistemas', 3500000, 'Universidad de la Vida', 0, 'Egresado', 'Ingeniería y Tecnología'),
            ('Administración de Empresas', 55, 32, 9, 'Profesional', 'Administrador de Empresas', 2800000, 'Universidad del Futuro', 1, 'Gestor Empresarial', 'Ciencias Económicas'),
            ('Psicología', 60, 34, 10, 'Profesional', 'Psicólogo', 3000000, 'Instituto Superior del Saber', 1, 'Investigador y Terapeuta', 'Ciencias Sociales y Humanas'),
            ('Contaduría Pública', 50, 30, 8, 'Profesional', 'Contador Público', 2500000, 'Universidad Financiera', 0, 'Asesor Contable', 'Ciencias Económicas'),
            ('Enfermería', 62, 36, 10, 'Profesional', 'Enfermero', 3200000, 'Universidad de la Salud', 1, 'Profesional Clínico', 'Ciencias de la Salud'),
            ('Arquitectura', 65, 38, 10, 'Profesional', 'Arquitecto', 4000000, 'Universidad Creativa', 1, 'Diseñador de Proyectos', 'Arquitectura y Urbanismo')");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE IF EXISTS usuarios');
        $this->addSql('DROP TABLE IF EXISTS carreras_academicas');
    }
}
