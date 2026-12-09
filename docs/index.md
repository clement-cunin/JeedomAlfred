# Alfred — Documentation

Alfred est un plugin Jeedom qui intègre un assistant IA directement dans votre tableau de bord domotique. Il supporte plusieurs fournisseurs de LLM (Mistral, Ollama, Gemini déprécié), s'appuie sur le protocole MCP pour interagir avec vos équipements, et mémorise des informations entre les sessions.

## Sommaire

| Page | Contenu |
|---|---|
| [Installation](installation.md) | Prérequis, installation depuis la Market, première activation |
| [Configuration](configuration.md) | Fournisseur LLM, clé API, prompt système, options avancées |
| [Serveurs MCP](mcp.md) | Connecter Alfred à JeedomMCP et d'autres serveurs MCP |
| [Interface de chat](utilisation.md) | Sessions, envoi de messages, affichage Markdown, débogage |
| [Mémoire persistante](memoire.md) | Sauvegarder et gérer les informations entre sessions |
| [Planification](planification.md) | Demander à Alfred d'agir plus tard |
| [Saisie et synthèse vocale](voix.md) | Microphone, dictée, TTS, sélection de voix |
| [Fichiers locaux](local-files.md) | Pièces jointes de session, outils LLM, API pour plugins externes |
| [Notifications push](push-notifications.md) | Envoyer des pushs depuis les scénarios, gestion des téléphones, clés VAPID |
| [Architecture technique](architecture.md) | Pour les développeurs : classes PHP, API SSE, base de données |
| [Base de données](database.md) | Schéma des tables MySQL, diagramme ER, migrations |

## Fonctionnalités principales

- **Multi-fournisseur** : Mistral, Ollama (local), Google Gemini (déprécié)
- **Streaming temps réel** : les réponses s'affichent mot par mot
- **Outils MCP** : Alfred peut contrôler vos équipements Jeedom via JeedomMCP
- **Mémoire persistante** : Alfred se souvient des informations entre les conversations
- **Planification** : Alfred peut exécuter des actions différées ("éteins les lumières dans 30 minutes")
- **Fichiers locaux** : joindre des PDF ou images à une conversation, Alfred les lit à la demande et peut créer des fichiers téléchargeables
- **Multi-sessions** : historique de conversations accessible dans la barre latérale
- **PWA** : installable sur mobile comme une application native
- **Notifications push** : envoyer des pushs depuis les scénarios Jeedom, avec mode Réflexion (Alfred raisonne avant d'envoyer)
