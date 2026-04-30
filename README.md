<p align="center">
  <img src="./docs/assets/logo.png" alt="Flow Arena" width="200"/>
</p>

<h1 align="center">Flow Arena (alpha version)</h1>

<p align="center">
  Lightweight workflow automation for individuals and small teams
</p>

---

## Overview

**Flow Arena** is a lightweight task automation system designed for personal use and small teams. It enables users to build and execute simple workflow processes without relying on complex enterprise-level solutions.

## Purpose

The system is intended to automate repetitive, routine operations by defining workflows — sequences of actions triggered by specific conditions or events.

## Architecture

Flow Arena is built with a modular architecture, providing:

- flexible functionality selection
- ability to include only required components
- simplified deployment and scaling

The system can be deployed on low-resource infrastructure, such as a small server or VPS.

## Features

- workflow creation and management
- trigger and action configuration
- sequential process execution
- basic internal module integration

## User Interface

The user interface is implemented as a step-by-step workflow builder, allowing users to:

- create workflows without deep technical expertise
- quickly configure process logic
- visually manage automation structures

## Limitations

Flow Arena is not intended for complex enterprise-grade scenarios and does not aim to fully replace large-scale automation platforms. The primary focus is simplicity, fast deployment, and efficiency for basic automation needs.


---

## Installation Guide

### Requirements

To run the application, you need a workstation or server with Docker installed.

### Clone repository and prepare Docker environment

```bash

git clone --branch docker-setup --single-branch git@github.com:gooody/flow-arena.git .
git clone git@github.com:gooody/flow-arena.git www/

```


### Start Docker

```bash

docker compose up

```

### Initial setup

Install and configure Composer dependencies, permissions, database, create an admin user, and build the frontend:

```bash

docker exec -it www.flow-arena.dev.loc 'install-demo'

```

### Install add-ons

Install specific add-on modules from repositories:

```bash

docker exec -it www.flow-arena.dev.loc 'install-add-on' gooody/flow-arena-api-receive-trigger-module

```


Or install all available add-ons:

```bash

docker exec -it www.flow-arena.dev.loc 'install-add-on' gooody/flow-arena-api-receive-trigger-module gooody/flow-arena-split-process-module gooody/flow-arena-switch-decision-module gooody/flow-arena-if-decision-module

```

## Access UI

After installation, the user interface is available at:

```
http://127.0.0.1:8003/login

```

**User:** root@email.dev
**Password:** dev




## License

MIT