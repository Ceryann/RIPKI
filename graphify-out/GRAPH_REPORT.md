# Graph Report - RIPKI  (2026-12-09)

## Corpus Check
- 57 files · ~54,040 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 251 nodes · 202 edges · 57 communities (45 shown, 12 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 4 edges (avg confidence: 0.8)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `d9ae3090`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- [[_COMMUNITY_Community 0|Community 0]]
- [[_COMMUNITY_Community 1|Community 1]]
- [[_COMMUNITY_Community 2|Community 2]]
- [[_COMMUNITY_Community 3|Community 3]]
- [[_COMMUNITY_Community 4|Community 4]]
- [[_COMMUNITY_Community 5|Community 5]]
- [[_COMMUNITY_Community 6|Community 6]]
- [[_COMMUNITY_Community 7|Community 7]]
- [[_COMMUNITY_Community 8|Community 8]]
- [[_COMMUNITY_Community 9|Community 9]]
- [[_COMMUNITY_Community 10|Community 10]]
- [[_COMMUNITY_Community 11|Community 11]]
- [[_COMMUNITY_Community 12|Community 12]]
- [[_COMMUNITY_Community 13|Community 13]]
- [[_COMMUNITY_Community 14|Community 14]]
- [[_COMMUNITY_Community 15|Community 15]]
- [[_COMMUNITY_Community 19|Community 19]]
- [[_COMMUNITY_Community 20|Community 20]]
- [[_COMMUNITY_Community 21|Community 21]]
- [[_COMMUNITY_Community 25|Community 25]]
- [[_COMMUNITY_Community 26|Community 26]]
- [[_COMMUNITY_Community 27|Community 27]]
- [[_COMMUNITY_Community 28|Community 28]]

## God Nodes (most connected - your core abstractions)
1. `Panduan Kolaborator RIPKI` - 12 edges
2. `require-dev` - 9 edges
3. `scripts` - 9 edges
4. `EmployeeFlowTest` - 9 edges
5. `Application` - 7 edges
6. `devDependencies` - 6 edges
7. `EmployeeController` - 6 edges
8. `AuthController` - 6 edges
9. `Memulai` - 6 edges
10. `config` - 5 edges

## Surprising Connections (you probably didn't know these)
- None detected - all connections are within the same source files.

## Communities (57 total, 12 thin omitted)

### Community 0 - "Community 0"
Cohesion: 0.08
Nodes (23): autoload, autoload-dev, psr-4, psr-4, description, extra, laravel, keywords (+15 more)

### Community 1 - "Community 1"
Cohesion: 0.09
Nodes (4): EmployeeController, JobController, EmployeeFlowTest, Application

### Community 2 - "Community 2"
Cohesion: 0.09
Nodes (22): 10. Cara kerja bareng lewat Git, 11. Kalau ada masalah, 1. Yang harus terpasang, 2. Terima akses repositori, 3. Unduh proyek, 4. Pasang dependensi PHP, 5. Siapkan file `.env`, 6. Buat database (+14 more)

### Community 3 - "Community 3"
Cohesion: 0.1
Nodes (20): Akun Demo & Data Awal, Cara Kerja Bareng Lewat Git, code:bash (./vendor/bin/pint), code:bash (pip install "graphifyy==0.8.3"), code:block7 (users), code:block8 (app/), code:bash (composer test), Daftar Isi (+12 more)

### Community 4 - "Community 4"
Cohesion: 0.13
Nodes (14): devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite, vite, optionalDependencies, @laravel/multiplex (+6 more)

### Community 5 - "Community 5"
Cohesion: 0.17
Nodes (12): code:bash (# 1. Unduh proyek), code:env (DB_CONNECTION=mysql), code:bash (touch database/database.sqlite   # Windows PowerShell: New-I), code:bash (php artisan migrate), code:bash (composer dev), code:bash (php artisan serve     # http://localhost:8000), Instalasi, Memulai (+4 more)

### Community 6 - "Community 6"
Cohesion: 0.22
Nodes (8): Agent Setup, code:sh (php -v), code:sh (/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"), code:powershell (Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Ne), code:sh (/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5), code:sh (composer require laravel/boost --dev), Laravel Application, Prerequisites

### Community 7 - "Community 7"
Cohesion: 0.22
Nodes (8): Agent Setup, code:sh (php -v), code:sh (/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"), code:powershell (Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Ne), code:sh (/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5), code:sh (composer require laravel/boost --dev), Laravel Application, Prerequisites

### Community 8 - "Community 8"
Cohesion: 0.22
Nodes (9): require-dev, fakerphp/faker, laravel/boost, laravel/pail, laravel/pao, laravel/pint, mockery/mockery, nunomaduro/collision (+1 more)

### Community 9 - "Community 9"
Cohesion: 0.22
Nodes (9): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+1 more)

### Community 11 - "Community 11"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

## Knowledge Gaps
- **98 isolated node(s):** `$schema`, `private`, `type`, `build`, `dev` (+93 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **12 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `require-dev` connect `Community 8` to `Community 0`?**
  _High betweenness centrality (0.011) - this node is a cross-community bridge._
- **Why does `scripts` connect `Community 9` to `Community 0`?**
  _High betweenness centrality (0.011) - this node is a cross-community bridge._
- **Why does `Memulai` connect `Community 5` to `Community 3`?**
  _High betweenness centrality (0.009) - this node is a cross-community bridge._
- **Are the 4 inferred relationships involving `Application` (e.g. with `.test_employee_dashboard_displays_profile_and_application_history()` and `.test_employee_can_apply_to_job_from_loker_and_prevents_duplicates()`) actually correct?**
  _`Application` has 4 INFERRED edges - model-reasoned connections that need verification._
- **What connects `$schema`, `private`, `type` to the rest of the system?**
  _98 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Community 0` be split into smaller, more focused modules?**
  _Cohesion score 0.08 - nodes in this community are weakly interconnected._
- **Should `Community 1` be split into smaller, more focused modules?**
  _Cohesion score 0.09 - nodes in this community are weakly interconnected._