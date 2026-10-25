<div align="center">
    <img src="public/img/logo2.png" alt="Description" style="width: 20rem;">
</div>
<h1 align="center">PYXIS</h1>
<p align="center">
    <b><i>Mobilize the static, energize the acquired</i></b><br>
    ---- <br>
    Mobile-first personal savings app that separates your available spending money from monthly provisions for annual expenses (vacations, insurance, equipment, etc.), helping you build reserves throughout the year while knowing exactly how much you can freely spend.
</p>

<p align="center">
  <a href="https://php.net">
    <img src="https://img.shields.io/badge/php-%5E8.4-blue?logo=php" alt="PHP Version">
  </a>
  <a href="https://symfony.com">
    <img src="https://img.shields.io/badge/symfony-8.1-000000.svg?logo=symfony" alt="Symfony">
  </a>
  <a href="https://github.com/JAGFx/pyxis/commits">
    <img src="https://img.shields.io/github/last-commit/JAGFx/pyxis" alt="Last Commit">
  </a>
  <a href="https://github.com/JAGFx/pyxis/tags">
    <img src="https://img.shields.io/github/v/tag/JAGFx/pyxis" alt="Latest Tag">
  </a>
  <a href="https://github.com/JAGFx/pyxis/tree/master?tab=MIT-1-ov-file">
    <img src="https://img.shields.io/badge/License-MIT-yellow.svg" alt="License: MIT">
  </a>
</p>

<h2 align="center">
  <a href="https://demo-pyxis.jagfx.fr/">
    Live demo
  </a>
</h2>

## ⚡ Technical Overview

This project primarily serves as a technical playground where I can take time to explore and refine my development practices. My objective is to make thoughtful technical choices while deepening my expertise with the technologies involved.

Beyond its core functionality, this savings application embodies my development philosophy: emphasizing quality, maintainability, and sustainable code. It stands as both a reflection of my current capabilities and my approach to web development.

The rise of AI has significantly democratized access to technical knowledge and made troubleshooting development issues more approachable.

Nevertheless, AI is a powerful tool, not a replacement for critical thinking. I embrace it as an invaluable development companion while maintaining full ownership of my architectural and technical decisions.

**The technical implementation reflects these core principles through:**

- 📱 **Mobile-First Approach** - Optimized UX design prioritizing mobile experience
- 🐳 **Containerized Development** - Dockerized environment for consistent development and deployment
- ⚡ **Modern Frontend Stack** - Symfony UX (Turbo, Stimulus) for enhanced user experience
- 🔍 **Code Quality Assurance** - Comprehensive linting with PHPStan, Rector and StyleLint
- 🧪 **Testing Suite** - Unit and functional tests with PHPUnit
- 🚀 **Automated CI/CD Pipeline** - GitHub Actions for continuous integration and deployment

## Development fixtures

Development fixtures are PHP scenarios in `fixtures/Story/DevelopmentStory.php`, built with the same Foundry factories as the tests (`fixtures/Factory`). Load them with `make fixture`, or `bin/php bin/console doctrine:fixtures:load`. Loading fixtures purges the target database.

The scenarios include cash flows across two accounts, opposite cash flows, entries with equal timestamps, an envelope reaching its savings target, and a failing periodic entry. Amounts are reproducible and stored in cents; scenario dates follow the current year.

See [the Symfony 8.1 migration notes](docs/symfony-8.1-upgrade.md) for dependency and deployment changes.

## ✨ Key Features

- 💰 **Dual Pool Management** - Separate tracking of discretionary spending money and monthly savings provisions
- 🏦 **Multi-Account Support** - Centralized management of multiple savings accounts and financial pools  
- 📋 **Fund Allocation** - Manual classification between spending funds and annual expense provisions
- 🎯 **Personal Project Budgeting** - Allocate portions of spending money to specific personal projects to track available funds  
- 📊 **Financial Pool Visualization** - Clear dashboard showing both spending and saving balances with progress tracking

## 🖼️ Interface Showcase

<p align="center">
  <img src="ressources/capture4.jpg" width="200" alt="Statistics">
  <img src="ressources/capture3.jpg" width="200" alt="Menu">
  <img src="ressources/capture2.jpg" width="200" alt="Entries list">
  <img src="ressources/capture1.jpg" width="200" alt="Entries search">
</p>
