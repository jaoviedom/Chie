---
name: security-audit
description: Ejecuta una auditoría integral de seguridad basada en OWASP Top 10, detección de secretos, SAST y auditoría de dependencias del stack antes de un despliegue o release. Genera un reporte priorizado en edd/reports/security-audit-YYYY-MM-DD.md.
disable-model-invocation: true
---

# Security Audit (Auditoría Integral OWASP Top 10 — Pre-Despliegue)

Realiza una revisión sistemática de seguridad sobre todo el repositorio (o sobre un módulo específico indicado por el usuario), adaptada al stack definido en `.agent/tech-stack.md` y a las reglas de `.agent/AGENTS.md`.

*(Recomendación: Para máxima imparcialidad, puede delegarse a un subagente independiente con contexto limpio `Role: 'Security Auditor'`).*

---

## 1. Herramientas Deterministas del Stack (`AGENT MUST EXECUTE`)

Detecta y ejecuta las herramientas de análisis de seguridad y dependencias disponibles para el stack del proyecto:
- **Python / Django / FastAPI:** `python manage.py check --deploy` (si es Django), `pip-audit` o `safety`, `bandit -r .` (si están instalados).
- **Node.js / TypeScript / Web:** `npm audit` / `pnpm audit` / `yarn audit`.
- **Go / Rust / Dart / PHP / Ruby:** `govulncheck ./...`, `cargo audit`, `bundle audit`, `composer audit`.
- **Escaneo de Secretos en el Repositorio:** Busca patrones de claves API, tokens privados, contraseñas hardcodeadas o archivos `.env` rastreados en git (`git ls-files | grep -E '\.env|secret|key'`).

---

## 2. Checklist Obligatorio OWASP Top 10

Inspecciona el código fuente y la configuración contra las 10 categorías:

| Código | Categoría OWASP | Qué Auditar en el Código |
|---|---|---|
| **A01** | Broken Access Control | Rutas/endpoints sin autenticación o sin verificación de rol (`AGENTS.md`); ausencia de validación de pertenencia (`IDOR` / *tenant scoping*); falta de protección CSRF. |
| **A02** | Cryptographic Failures | Secretos/llaves hardcodeados; algoritmos débiles (MD5/SHA1 para contraseñas); cookies de sesión sin `HttpOnly`, `Secure`, `SameSite`. |
| **A03** | Injection (SQLi / XSS / Cmd) | Queries SQL con interpolación/concatenación; renderizado HTML sin escape (`\|safe`, `dangerouslySetInnerHTML`, `innerHTML`); `eval`, `exec`, `subprocess(..., shell=True)` con entrada del usuario. |
| **A04** | Insecure Design | Reglas críticas validadas solo en frontend; *mass assignment* sin *allowlist* de campos; falta de transacciones atómicas en mutaciones financieras o de stock. |
| **A05** | Security Misconfiguration | `DEBUG=True` en configuración productiva; CORS demasiado permisivo (`*` con credenciales); headers faltantes (CSP, HSTS, `X-Frame-Options`); exposición de *stack traces* en errores 500. |
| **A06** | Vulnerable Components | Dependencias con CVEs críticos/altos detectadas por el gestor de paquetes. |
| **A07** | Auth & Identification | Falta de rate limiting en login/reset; sesiones sin expiración; mensajes que permiten enumerar usuarios registrados. |
| **A08** | Software & Data Integrity | Deserialización insegura (`pickle.loads`, `yaml.load` sin `SafeLoader`); webhooks sin verificación de firma criptográfica. |
| **A09** | Logging & Monitoring | Impresión de contraseñas, tokens JWT/API o PII sensible en logs o consola; falta de registro en operaciones administrativas críticas. |
| **A10** | SSRF | Peticiones HTTP salientes hacia URLs provistas por el usuario sin validación de esquema (`https`) ni bloqueo de IPs privadas/internas. |

---

## 3. Formato del Reporte Obligatorio (`edd/reports/security-audit-YYYY-MM-DD.md`)

Guarda el reporte en `edd/reports/security-audit-YYYY-MM-DD.md` y muéstralo en el chat:

```markdown
## 🔒 Reporte de Auditoría de Seguridad (OWASP Top 10)

**Fecha:** YYYY-MM-DD  
**Alcance:** `<Repositorio completo | módulo>`  
**Veredicto Pre-Despliegue:** `[✅ APTO PARA DESPLIEGUE | ⚠️ APTO CON RIESGOS MENORES | ❌ BLOQUEADO — CORREGIR ANTES DE DESPLEGAR]`

### 1. Escáneres Deterministas Ejecutados
- `<comando>` → `<resultado>`

### 2. Hallazgos Priorizados (OWASP Top 10)

| Severidad | OWASP | Archivo (`file:line`) | Vulnerabilidad / Riesgo | Remediación Recomendada |
|---|---|---|---|---|
| `Critical / High / Medium / Low` | `A01..A10` | `<ruta:línea>` | `<descripción concreta>` | `<cómo corregirlo>` |

### 3. Plan de Remediación Inmediata
1. `<Lista priorizada de correcciones Critical/High antes de desplegar>`
```
