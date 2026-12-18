-- =========================================================================
-- BASE DE DADOS: PLATAFORMA_VIAGENS (MVP)
-- SGBD: MySQL 8.0+
-- =========================================================================

DROP DATABASE IF EXISTS plataforma_viagens;
CREATE DATABASE plataforma_viagens
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE plataforma_viagens;

-- =========================================================================
-- 1. UTILIZADORES, PERFIS E PREFERÊNCIAS
-- =========================================================================

CREATE TABLE utilizador (
    id_utilizador   BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    email           VARCHAR(255)    NOT NULL,
    password_hash   VARCHAR(255)    NOT NULL,
    nome            VARCHAR(150)    NOT NULL,
    telefone        VARCHAR(30)     NULL,
    foto_perfil_url VARCHAR(500)    NULL,
    tipo_perfil     ENUM('VIAJANTE', 'FORNECEDOR', 'ADMIN') NOT NULL DEFAULT 'VIAJANTE',
    ativo           BOOLEAN         NOT NULL DEFAULT TRUE,
    data_registo    DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ultimo_login    DATETIME        NULL,

    CONSTRAINT pk_utilizador PRIMARY KEY (id_utilizador),
    CONSTRAINT uk_utilizador_email UNIQUE (email),
    INDEX idx_utilizador_perfil (tipo_perfil)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE fornecedor_detalhe (
    id_fornecedor       BIGINT UNSIGNED NOT NULL,
    nome_comercial      VARCHAR(150)    NOT NULL,
    nif                 VARCHAR(20)     NOT NULL,
    morada              VARCHAR(255)    NOT NULL,
    cidade              VARCHAR(100)    NOT NULL,
    website_url         VARCHAR(500)    NULL,
    descricao_comercial TEXT            NULL,
    adesao_confirmada   BOOLEAN         NOT NULL DEFAULT FALSE,
    data_confirmacao    DATETIME        NULL,

    CONSTRAINT pk_fornecedor_detalhe PRIMARY KEY (id_fornecedor),
    CONSTRAINT uk_fornecedor_nif UNIQUE (nif),
    CONSTRAINT fk_fornecedor_utilizador FOREIGN KEY (id_fornecedor)
        REFERENCES utilizador (id_utilizador)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE categoria (
    id_categoria INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome         VARCHAR(80)  NOT NULL,
    descricao    VARCHAR(255) NULL,
    icone        VARCHAR(100) NULL,

    CONSTRAINT pk_categoria PRIMARY KEY (id_categoria),
    CONSTRAINT uk_categoria_nome UNIQUE (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE preferencia_viajante (
    id_utilizador BIGINT UNSIGNED NOT NULL,
    id_categoria  INT UNSIGNED    NOT NULL,

    CONSTRAINT pk_preferencia_viajante PRIMARY KEY (id_utilizador, id_categoria),
    CONSTRAINT fk_pref_utilizador FOREIGN KEY (id_utilizador)
        REFERENCES utilizador (id_utilizador)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_pref_categoria FOREIGN KEY (id_categoria)
        REFERENCES categoria (id_categoria)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =========================================================================
-- 2. GEOGRAFIA E CATÁLOGO CENTRALIZADO
-- =========================================================================

CREATE TABLE destino (
    id_destino      INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    nome            VARCHAR(120)  NOT NULL,
    pais            VARCHAR(100)  NOT NULL,
    regiao          VARCHAR(120)  NULL,
    latitude        DECIMAL(9, 6) NOT NULL,
    longitude       DECIMAL(9, 6) NOT NULL,
    descricao       TEXT          NULL,
    imagem_capa_url VARCHAR(500)  NULL,

    CONSTRAINT pk_destino PRIMARY KEY (id_destino),
    CONSTRAINT uk_destino_nome_pais UNIQUE (nome, pais),
    INDEX idx_destino_coords (latitude, longitude)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE ponto_interesse (
    id_poi                  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_destino              INT UNSIGNED    NOT NULL,
    id_categoria            INT UNSIGNED    NOT NULL,
    id_fornecedor           BIGINT UNSIGNED NULL,
    origem_dados            ENUM('API_EXTERNA', 'FORNECEDOR') NOT NULL,
    id_externo_api          VARCHAR(150)    NULL,
    nome                    VARCHAR(200)    NOT NULL,
    descricao               TEXT            NULL,
    morada                  VARCHAR(255)    NULL,
    latitude                DECIMAL(9, 6)   NOT NULL,
    longitude               DECIMAL(9, 6)   NOT NULL,
    tipo_custo              ENUM('GRATUITO', 'PAGO', 'NAO_INFORMADO') NOT NULL DEFAULT 'NAO_INFORMADO',
    custo_medio_estimado    DECIMAL(10, 2)  NULL,
    exige_reserva           BOOLEAN         NOT NULL DEFAULT FALSE,
    link_externo_reserva    VARCHAR(500)    NULL,
    estado_publicacao       ENUM('ATIVO', 'PAUSADO', 'REMOVIDO') NOT NULL DEFAULT 'ATIVO',
    e_evento                BOOLEAN         NOT NULL DEFAULT FALSE,
    data_inicio_evento      DATETIME        NULL,
    data_fim_evento         DATETIME        NULL,
    data_criacao            DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data_ultima_atualizacao DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT pk_ponto_interesse PRIMARY KEY (id_poi),
    CONSTRAINT uk_poi_externo UNIQUE (origem_dados, id_externo_api),
    CONSTRAINT fk_poi_destino FOREIGN KEY (id_destino)
        REFERENCES destino (id_destino)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    CONSTRAINT fk_poi_categoria FOREIGN KEY (id_categoria)
        REFERENCES categoria (id_categoria)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    CONSTRAINT fk_poi_fornecedor FOREIGN KEY (id_fornecedor)
        REFERENCES fornecedor_detalhe (id_fornecedor)
        ON DELETE SET NULL
        ON UPDATE CASCADE,
    CONSTRAINT chk_poi_custo_positivo CHECK (custo_medio_estimado IS NULL OR custo_medio_estimado >= 0),
    CONSTRAINT chk_poi_datas_evento CHECK (
        data_inicio_evento IS NULL OR data_fim_evento IS NULL OR data_fim_evento >= data_inicio_evento
    ),
    INDEX idx_poi_filtros (id_destino, id_categoria, tipo_custo, estado_publicacao),
    INDEX idx_poi_coords (latitude, longitude),
    INDEX idx_poi_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE poi_imagem (
    id_imagem  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_poi     BIGINT UNSIGNED NOT NULL,
    url_imagem VARCHAR(500)    NOT NULL,
    legenda    VARCHAR(255)    NULL,
    ordem      INT UNSIGNED    NOT NULL DEFAULT 1,
    e_capa     BOOLEAN         NOT NULL DEFAULT FALSE,

    CONSTRAINT pk_poi_imagem PRIMARY KEY (id_imagem),
    CONSTRAINT fk_poi_imagem_poi FOREIGN KEY (id_poi)
        REFERENCES ponto_interesse (id_poi)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    INDEX idx_poi_imagem_ordem (id_poi, ordem)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE poi_perfil_grupo (
    id_poi       BIGINT UNSIGNED NOT NULL,
    perfil_grupo ENUM('SOZINHO', 'CASAL', 'FAMILIA', 'AMIGOS') NOT NULL,

    CONSTRAINT pk_poi_perfil_grupo PRIMARY KEY (id_poi, perfil_grupo),
    CONSTRAINT fk_poi_grupo_poi FOREIGN KEY (id_poi)
        REFERENCES ponto_interesse (id_poi)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE favorito (
    id_utilizador BIGINT UNSIGNED NOT NULL,
    id_poi        BIGINT UNSIGNED NOT NULL,
    data_adicao   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT pk_favorito PRIMARY KEY (id_utilizador, id_poi),
    CONSTRAINT fk_favorito_utilizador FOREIGN KEY (id_utilizador)
        REFERENCES utilizador (id_utilizador)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_favorito_poi FOREIGN KEY (id_poi)
        REFERENCES ponto_interesse (id_poi)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =========================================================================
-- 3. GUIAS DE VIAGEM E EXPERIÊNCIAS
-- =========================================================================

CREATE TABLE guia (
    id_guia         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_destino      INT UNSIGNED    NOT NULL,
    id_categoria    INT UNSIGNED    NOT NULL,
    id_autor        BIGINT UNSIGNED NULL,
    titulo          VARCHAR(200)    NOT NULL,
    descricao       TEXT            NULL,
    tipo_origem     ENUM('PLATAFORMA', 'PARCEIRO', 'UTILIZADOR') NOT NULL DEFAULT 'PLATAFORMA',
    publico         BOOLEAN         NOT NULL DEFAULT TRUE,
    imagem_capa_url VARCHAR(500)    NULL,
    data_criacao    DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT pk_guia PRIMARY KEY (id_guia),
    CONSTRAINT fk_guia_destino FOREIGN KEY (id_destino)
        REFERENCES destino (id_destino)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    CONSTRAINT fk_guia_categoria FOREIGN KEY (id_categoria)
        REFERENCES categoria (id_categoria)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    CONSTRAINT fk_guia_autor FOREIGN KEY (id_autor)
        REFERENCES utilizador (id_utilizador)
        ON DELETE SET NULL
        ON UPDATE CASCADE,
    INDEX idx_guia_filtros (id_destino, id_categoria, publico, tipo_origem)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE guia_item (
    id_guia_item    BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_guia         BIGINT UNSIGNED NOT NULL,
    id_poi          BIGINT UNSIGNED NOT NULL,
    ordem_sequencia INT UNSIGNED    NOT NULL,
    notas_dica      TEXT            NULL,

    CONSTRAINT pk_guia_item PRIMARY KEY (id_guia_item),
    CONSTRAINT uk_guia_poi UNIQUE (id_guia, id_poi),
    CONSTRAINT fk_guia_item_guia FOREIGN KEY (id_guia)
        REFERENCES guia (id_guia)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_guia_item_poi FOREIGN KEY (id_poi)
        REFERENCES ponto_interesse (id_poi)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    INDEX idx_guia_item_ordem (id_guia, ordem_sequencia)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =========================================================================
-- 4. VIAGENS, ITINERÁRIOS, AGENDA E CUSTOS
-- =========================================================================

CREATE TABLE viagem (
    id_viagem                  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_utilizador              BIGINT UNSIGNED NOT NULL,
    id_guia_origem             BIGINT UNSIGNED NULL,
    nome                       VARCHAR(150)    NOT NULL,
    data_inicio                DATE            NOT NULL,
    data_fim                   DATE            NOT NULL,
    perfil_grupo               ENUM('SOZINHO', 'CASAL', 'FAMILIA', 'AMIGOS') NOT NULL,
    meio_transporte            ENUM('CARRO_PROPRIO', 'TRANSPORTE_PUBLICO') NOT NULL,
    simulacao_financeira_ativa BOOLEAN         NOT NULL DEFAULT FALSE,
    orcamento_inicial          DECIMAL(10, 2)  NULL,
    custo_deslocacao_estimado  DECIMAL(10, 2)  NOT NULL DEFAULT 0.00,
    estado                     ENUM('PLANEAMENTO', 'CONCLUIDA') NOT NULL DEFAULT 'PLANEAMENTO',
    data_criacao               DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT pk_viagem PRIMARY KEY (id_viagem),
    CONSTRAINT fk_viagem_utilizador FOREIGN KEY (id_utilizador)
        REFERENCES utilizador (id_utilizador)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_viagem_guia_origem FOREIGN KEY (id_guia_origem)
        REFERENCES guia (id_guia)
        ON DELETE SET NULL
        ON UPDATE CASCADE,
    CONSTRAINT chk_viagem_datas CHECK (data_fim >= data_inicio),
    CONSTRAINT chk_viagem_orcamento CHECK (orcamento_inicial IS NULL OR orcamento_inicial >= 0),
    CONSTRAINT chk_viagem_deslocacao CHECK (custo_deslocacao_estimado >= 0),
    INDEX idx_viagem_utilizador_estado (id_utilizador, estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE viagem_destino (
    id_viagem_destino BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_viagem         BIGINT UNSIGNED NOT NULL,
    id_destino        INT UNSIGNED    NOT NULL,
    data_chegada      DATE            NOT NULL,
    data_partida      DATE            NOT NULL,
    ordem             INT UNSIGNED    NOT NULL DEFAULT 1,

    CONSTRAINT pk_viagem_destino PRIMARY
