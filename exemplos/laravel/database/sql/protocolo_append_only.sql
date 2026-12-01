-- Protocolo com força probatória: tabela que só aceita INSERT (MySQL 8 / MariaDB 10.6+).
-- Rode pelo phpMyAdmin ou numa migration com DB::unprepared().
--
-- Atenção em hospedagem compartilhada: criar TRIGGER exige o privilégio TRIGGER, e com
-- log binário ligado o MySQL pode exigir SUPER (ou log_bin_trust_function_creators=1).
-- Se a hospedagem recusar, mantenha a trava no app (model que lança exceção em update/delete)
-- e a cadeia de hashes abaixo, que denuncia qualquer alteração.

CREATE TABLE protocolo_eventos (
  id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  tenant_id      BIGINT UNSIGNED NOT NULL,
  documento_id   BIGINT UNSIGNED NOT NULL,
  evento         VARCHAR(30)  NOT NULL,       -- ENVIADO, ENTREGUE, LIDO, BAIXADO, FALHOU
  sha256_arquivo CHAR(64)     NOT NULL,       -- hash do binário exato enviado
  hash_anterior  CHAR(64)     NULL,           -- hash da linha anterior do mesmo documento (cadeia)
  hash_linha     CHAR(64)     NOT NULL,       -- sha256(hash_anterior + campos desta linha)
  ip             VARCHAR(45)  NULL,
  porta          INT UNSIGNED NULL,           -- porta lógica de origem, quando disponível
  user_agent     VARCHAR(500) NULL,
  payload_bruto  LONGTEXT     NULL,           -- corpo do webhook do provedor (e-mail, WhatsApp)
  ocorrido_em_utc DATETIME(6) NOT NULL,       -- sempre UTC
  INDEX idx_protocolo_tenant_doc (tenant_id, documento_id, id),
  CONSTRAINT fk_protocolo_tenant FOREIGN KEY (tenant_id) REFERENCES tenants (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TRIGGER protocolo_eventos_sem_update
BEFORE UPDATE ON protocolo_eventos
FOR EACH ROW
SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'protocolo_eventos aceita apenas INSERT';

CREATE TRIGGER protocolo_eventos_sem_delete
BEFORE DELETE ON protocolo_eventos
FOR EACH ROW
SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'protocolo_eventos aceita apenas INSERT';
