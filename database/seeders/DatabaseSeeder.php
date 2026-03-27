<?php

namespace Database\Seeders;

use App\Models\LearningSession;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        LearningSession::create([
            'topic' => 'Wie funktioniert Machine Learning?',
            'author' => 'Noel Lang',
            'icon' => 'brain-circuit',
            'status' => 'completed',
            'content' => [
                'introduction' => 'Machine Learning ist eine Schlüsseltechnologie der modernen KI. Computer lernen aus Daten, statt explizit programmiert zu werden. In dieser Lerneinheit erfährst du die Grundlagen, die wichtigsten Algorithmen-Typen und wie ML bereits heute deinen Alltag beeinflusst.',
                'learning_objectives' => [
                    'Die drei Haupttypen des Machine Learning unterscheiden können',
                    'Verstehen, wie ein ML-Modell aus Daten lernt',
                    'Reale Anwendungsbeispiele erkennen und einordnen',
                ],
                'nuggets' => [
                    [
                        'emoji' => '🎯',
                        'title' => 'Supervised Learning: Lernen mit Lehrer',
                        'content' => 'Beim Supervised Learning wird ein Modell mit gelabelten Daten trainiert – also Beispielen, bei denen die richtige Antwort bekannt ist. Das Modell lernt die Muster und kann dann Vorhersagen für neue, ungesehene Daten treffen.',
                        'key_insight' => 'Supervised Learning ist wie ein Schüler, der mit Musterlösungen übt – je mehr gute Beispiele, desto besser die Vorhersagen.',
                        'example' => 'E-Mail-Spamfilter: Tausende E-Mails werden als "Spam" oder "Kein Spam" markiert. Das Modell lernt, welche Wörter und Muster typisch für Spam sind, und filtert neue E-Mails automatisch.',
                    ],
                    [
                        'emoji' => '🔍',
                        'title' => 'Unsupervised Learning: Muster selbst entdecken',
                        'content' => 'Hier bekommt das Modell keine Labels – es muss selbst Strukturen und Muster in den Daten finden. Clustering-Algorithmen gruppieren ähnliche Datenpunkte, Dimensionsreduktion vereinfacht komplexe Daten.',
                        'key_insight' => 'Unsupervised Learning ist der Entdecker unter den ML-Typen – es findet Zusammenhänge, die Menschen vielleicht übersehen würden.',
                        'example' => 'Kundensegmentierung im E-Commerce: Ein Algorithmus analysiert Kaufverhalten und gruppiert Kunden automatisch in Segmente wie "Schnäppchenjäger", "Premium-Käufer" oder "Gelegenheitskäufer".',
                    ],
                    [
                        'emoji' => '🎮',
                        'title' => 'Reinforcement Learning: Lernen durch Versuch und Irrtum',
                        'content' => 'Ein Agent interagiert mit einer Umgebung und lernt durch Belohnungen und Bestrafungen die optimale Strategie. Anders als beim Supervised Learning gibt es keine Musterlösungen – der Agent muss selbst herausfinden, was funktioniert.',
                        'key_insight' => 'Reinforcement Learning ist wie ein Kind, das Fahrradfahren lernt – durch Ausprobieren und Feedback wird es immer besser.',
                        'example' => 'AlphaGo von DeepMind besiegte den besten Go-Spieler der Welt, indem es Millionen von Spielen gegen sich selbst spielte und dabei Strategien entwickelte, die kein Mensch zuvor gesehen hatte.',
                    ],
                    [
                        'emoji' => '⚡',
                        'title' => 'Der Training-Prozess: Wie Modelle lernen',
                        'content' => 'ML-Modelle werden iterativ trainiert. In jedem Durchgang (Epoche) sieht das Modell die Trainingsdaten, macht Vorhersagen, vergleicht sie mit der Wahrheit und passt seine internen Parameter an. Dieser Prozess heißt Gradientenabstieg.',
                        'key_insight' => 'Training ist ein Optimierungsprozess – das Modell reduziert Schritt für Schritt den Unterschied zwischen Vorhersage und Realität.',
                        'example' => 'Ein Bilderkennungsmodell wird mit 10.000 Katzen- und Hundefotos trainiert. Nach 50 Epochen erkennt es den Unterschied mit 98% Genauigkeit – anfangs lag es bei nur 50% (Zufall).',
                    ],
                ],
                'key_takeaways' => [
                    'Supervised Learning braucht gelabelte Daten und eignet sich für Klassifikation und Vorhersage',
                    'Unsupervised Learning findet selbstständig Muster – ideal für Segmentierung und Anomalie-Erkennung',
                    'Reinforcement Learning lernt durch Interaktion und ist die Basis für autonome Systeme',
                    'Die Qualität der Trainingsdaten ist der wichtigste Faktor für gute ML-Modelle',
                    'ML steckt bereits in Spamfiltern, Empfehlungssystemen, Sprachassistenten und vielem mehr',
                ],
                'sources' => [
                    ['title' => 'Google Machine Learning Crash Course', 'url' => 'https://developers.google.com/machine-learning'],
                    ['title' => 'Stanford CS229 Lecture Notes', 'url' => 'https://cs229.stanford.edu/'],
                    ['title' => 'DeepMind AlphaGo', 'url' => 'https://deepmind.google/technologies/alphago/'],
                ],
            ],
            'created_at' => '2026-03-20 14:30:00',
        ]);

        LearningSession::create([
            'topic' => 'Was ist ein Data Mesh?',
            'author' => 'Noel Lang',
            'icon' => 'database',
            'status' => 'completed',
            'content' => [
                'introduction' => 'Data Mesh ist ein dezentraler Architekturansatz für analytische Daten, der die Verantwortung für Daten an die Fachdomänen zurückgibt. Statt eines zentralen Data Teams werden Daten als Produkt behandelt, die von den Teams bereitgestellt werden, die sie am besten verstehen. In dieser Lerneinheit lernst du die vier Kernprinzipien und warum Data Mesh die Art verändert, wie Unternehmen mit Daten arbeiten.',
                'learning_objectives' => [
                    'Die vier Kernprinzipien von Data Mesh benennen und erklären können',
                    'Verstehen, warum zentrale Data-Warehouse-Ansätze an ihre Grenzen stoßen',
                    'Die Rolle von Domain Ownership und Data as a Product einordnen',
                ],
                'nuggets' => [
                    [
                        'emoji' => '🏠',
                        'title' => 'Domain Ownership: Datenverantwortung dezentralisieren',
                        'content' => 'Im Data Mesh gehören die analytischen Daten der Fachdomäne, die sie erzeugt. Das Vertriebsteam ist verantwortlich für Vertriebsdaten, das Logistikteam für Lieferdaten. Jede Domäne kennt ihre Daten am besten und kann sie in hoher Qualität bereitstellen.',
                        'key_insight' => 'Wer die Daten erzeugt, versteht sie am besten – deshalb sollte dieses Team auch für ihre analytische Bereitstellung verantwortlich sein.',
                        'example' => 'Statt dass ein zentrales BI-Team Vertriebsdaten interpretiert und transformiert, baut das Vertriebsteam selbst ein "Sales Analytics"-Datenprodukt, das bereits korrekt aufbereitet und dokumentiert ist.',
                    ],
                    [
                        'emoji' => '📦',
                        'title' => 'Data as a Product: Qualität durch Produktdenken',
                        'content' => 'Daten werden wie ein Produkt behandelt – mit klaren Qualitätsstandards, Dokumentation, SLAs und einem verantwortlichen Product Owner. Konsumenten sollen Daten einfach finden, verstehen und nutzen können, ohne das erzeugende Team fragen zu müssen.',
                        'key_insight' => 'Ein Datenprodukt ist erst dann gut, wenn es discoverable, addressable, trustworthy, self-describing, interoperable und secure ist.',
                        'example' => 'Ein "Customer 360"-Datenprodukt bietet eine konsolidierte Kundensicht mit Schema-Dokumentation, Datenqualitäts-Checks, Freshness-Garantien und einem Data Contract, der Breaking Changes verhindert.',
                    ],
                    [
                        'emoji' => '🛠️',
                        'title' => 'Self-Serve Data Platform: Infrastruktur als Enabler',
                        'content' => 'Damit Domänen-Teams eigenständig Datenprodukte bauen können, brauchen sie eine Self-Serve-Plattform. Diese stellt Werkzeuge bereit für Datenspeicherung, Transformation, Monitoring und Bereitstellung – ohne dass jedes Team die Infrastruktur selbst aufbauen muss.',
                        'key_insight' => 'Die Plattform senkt die Hürde für Domänen-Teams: Sie müssen keine Data Engineers sein, um hochwertige Datenprodukte zu liefern.',
                        'example' => 'Ein internes Portal, in dem ein Domänen-Team per Klick eine neue Datenpipeline anlegen, Qualitäts-Checks konfigurieren und das Datenprodukt im Datenkatalog veröffentlichen kann – alles standardisiert und automatisiert.',
                    ],
                    [
                        'emoji' => '⚖️',
                        'title' => 'Federated Computational Governance: Regeln ohne Flaschenhals',
                        'content' => 'Governance wird nicht zentral diktiert, sondern föderiert umgesetzt. Globale Standards (Namenskonventionen, Sicherheit, Interoperabilität) werden gemeinsam definiert und automatisch durch die Plattform durchgesetzt. Domänen behalten Autonomie innerhalb dieser Leitplanken.',
                        'key_insight' => 'Federated Governance balanciert Autonomie und Interoperabilität – globale Regeln werden automatisiert, nicht bürokratisch durchgesetzt.',
                        'example' => 'Jedes Datenprodukt muss automatisch PII-Felder taggen, ein standardisiertes Schema-Format nutzen und Freshness-Metriken bereitstellen. Die Plattform prüft dies bei jeder Veröffentlichung automatisch.',
                    ],
                ],
                'key_takeaways' => [
                    'Data Mesh dezentralisiert Datenverantwortung an die Fachdomänen, die ihre Daten am besten kennen',
                    'Daten werden als Produkt mit klaren Qualitätsstandards und Ownership behandelt',
                    'Eine Self-Serve-Plattform befähigt Domänen-Teams, eigenständig Datenprodukte zu bauen',
                    'Federated Governance stellt globale Standards sicher, ohne zum Flaschenhals zu werden',
                    'Data Mesh löst die Skalierungsprobleme zentraler Data-Warehouse- und Data-Lake-Ansätze',
                ],
                'sources' => [
                    ['title' => 'Zhamak Dehghani – Data Mesh: Delivering Data-Driven Value at Scale', 'url' => 'https://www.oreilly.com/library/view/data-mesh/9781492092384/'],
                    ['title' => 'Martin Fowler – Data Mesh Principles', 'url' => 'https://martinfowler.com/articles/data-mesh-principles.html'],
                    ['title' => 'Thoughtworks Technology Radar – Data Mesh', 'url' => 'https://www.thoughtworks.com/radar/techniques/data-mesh'],
                ],
            ],
            'created_at' => '2026-03-23 09:15:00',
        ]);

        LearningSession::create([
            'topic' => 'Prompt Engineering Grundlagen',
            'author' => 'Noel Lang',
            'icon' => 'message-square-code',
            'status' => 'completed',
            'content' => [
                'introduction' => 'Prompt Engineering ist die Kunst, KI-Modelle durch geschickte Anweisungen zu optimalen Ergebnissen zu führen. Die Qualität des Outputs hängt maßgeblich von der Qualität des Inputs ab. In dieser Lerneinheit lernst du die wichtigsten Techniken, um konsistent bessere Antworten von Large Language Models zu bekommen.',
                'learning_objectives' => [
                    'Die Grundprinzipien effektiver Prompts verstehen und anwenden',
                    'Verschiedene Prompting-Techniken gezielt einsetzen können',
                    'Typische Fehler erkennen und vermeiden',
                ],
                'nuggets' => [
                    [
                        'emoji' => '📝',
                        'title' => 'Klare Anweisungen: Präzision schlägt Kürze',
                        'content' => 'Der wichtigste Grundsatz: Sei spezifisch. Vage Prompts führen zu vagen Antworten. Definiere das gewünschte Format, die Zielgruppe, den Umfang und den Stil. Je klarer deine Anweisung, desto weniger muss das Modell raten.',
                        'key_insight' => 'Ein guter Prompt beantwortet drei Fragen: Was soll das Modell tun? Für wen? In welchem Format?',
                        'example' => 'Statt "Erkläre mir Kubernetes" besser: "Erkläre Kubernetes in 3 Absätzen für einen Junior-Entwickler, der Docker kennt aber noch nie mit Orchestrierung gearbeitet hat. Verwende eine Analogie aus dem Alltag."',
                    ],
                    [
                        'emoji' => '🎭',
                        'title' => 'Kontext und Rolle: Das Modell richtig einrahmen',
                        'content' => 'Gib dem Modell Kontext über die Situation und weise ihm eine Rolle zu. System-Prompts definieren das Verhalten über die gesamte Konversation. Hintergrundwissen hilft dem Modell, relevantere Antworten zu generieren.',
                        'key_insight' => 'Kontext ist der Unterschied zwischen einer generischen Wikipedia-Antwort und einer maßgeschneiderten Lösung für dein spezifisches Problem.',
                        'example' => '"Du bist ein erfahrener Data Engineer bei einem E-Commerce-Unternehmen. Unser Data Warehouse läuft auf BigQuery, wir verarbeiten 50 Mio. Events pro Tag. Wie sollten wir unsere Partitionierungsstrategie optimieren?"',
                    ],
                    [
                        'emoji' => '💡',
                        'title' => 'Few-Shot Prompting: Lernen durch Beispiele',
                        'content' => 'Zeige dem Modell 2-3 Beispiele des gewünschten Outputs, bevor du die eigentliche Aufgabe stellst. Das Modell erkennt das Muster und reproduziert es. Besonders nützlich für spezifische Formate, Schreibstile oder Klassifikationsaufgaben.',
                        'key_insight' => 'Beispiele sind mächtiger als Beschreibungen – statt das gewünschte Format zu erklären, zeige es einfach.',
                        'example' => '"Klassifiziere den Kundenfeedback-Typ:\n\nFeedback: \"Die Lieferung kam 3 Tage zu spät\" → Kategorie: Logistik\nFeedback: \"App stürzt beim Checkout ab\" → Kategorie: Technik\nFeedback: \"Der Berater war sehr freundlich\" → Kategorie: Service\n\nFeedback: \"Rechnung stimmt nicht mit Bestellung überein\" → Kategorie:"',
                    ],
                    [
                        'emoji' => '🔗',
                        'title' => 'Chain-of-Thought: Schritt für Schritt denken',
                        'content' => 'Fordere das Modell auf, seinen Denkprozess explizit zu machen. Bei komplexen Aufgaben verbessert schrittweises Reasoning die Qualität erheblich. Das Modell macht weniger logische Fehler, wenn es Zwischenschritte ausformuliert.',
                        'key_insight' => 'Chain-of-Thought verwandelt das Modell von einem Antwort-Generator in einen Denk-Partner, der seine Logik transparent macht.',
                        'example' => '"Analysiere, ob wir unsere Microservices-Architektur beibehalten oder zu einem Modular Monolith wechseln sollten. Denke Schritt für Schritt: 1) Analysiere unsere aktuelle Situation, 2) Liste Vor- und Nachteile beider Ansätze, 3) Bewerte anhand unserer Team-Größe von 8 Entwicklern, 4) Gib eine begründete Empfehlung."',
                    ],
                ],
                'key_takeaways' => [
                    'Spezifische Prompts mit klarem Format, Zielgruppe und Kontext liefern deutlich bessere Ergebnisse',
                    'System-Prompts und Rollenzuweisungen rahmen das Modellverhalten für die gesamte Konversation',
                    'Few-Shot-Beispiele sind oft effektiver als lange Beschreibungen des gewünschten Formats',
                    'Chain-of-Thought-Prompting verbessert das Reasoning bei komplexen, mehrstufigen Aufgaben',
                    'Iteratives Verfeinern von Prompts ist normal – der erste Versuch ist selten der beste',
                ],
                'sources' => [
                    ['title' => 'OpenAI Prompt Engineering Guide', 'url' => 'https://platform.openai.com/docs/guides/prompt-engineering'],
                    ['title' => 'Anthropic Prompt Engineering Documentation', 'url' => 'https://docs.anthropic.com/en/docs/build-with-claude/prompt-engineering'],
                    ['title' => 'Google – Prompt Engineering Best Practices', 'url' => 'https://ai.google.dev/gemini-api/docs/prompting-intro'],
                ],
            ],
            'created_at' => '2026-03-25 16:45:00',
        ]);
    }
}
