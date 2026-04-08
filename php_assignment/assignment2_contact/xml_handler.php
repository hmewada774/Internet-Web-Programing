<?php
// xml_handler.php — All XML operations for contacts.xml

define('XML_FILE', __DIR__ . '/contacts.xml');

/**
 * Save a new contact to contacts.xml
 * Creates the file if it does not exist.
 */
function saveContactToXML(string $name, string $email, string $subject, string $message): bool {
    // Load existing or create new XML document
    if (file_exists(XML_FILE)) {
        $xml = simplexml_load_file(XML_FILE);
        if ($xml === false) return false;
    } else {
        $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><contacts/>');
    }

    // Append new <contact> node
    $contact = $xml->addChild('contact');
    $contact->addChild('id',        uniqid('c', true));
    $contact->addChild('name',      htmlspecialchars($name,    ENT_XML1, 'UTF-8'));
    $contact->addChild('email',     htmlspecialchars($email,   ENT_XML1, 'UTF-8'));
    $contact->addChild('subject',   htmlspecialchars($subject, ENT_XML1, 'UTF-8'));
    $contact->addChild('message',   htmlspecialchars($message, ENT_XML1, 'UTF-8'));
    $contact->addChild('timestamp', date('Y-m-d H:i:s'));

    // Use DOMDocument to pretty-print the output
    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput       = true;
    $dom->loadXML($xml->asXML());

    return $dom->save(XML_FILE) !== false;
}

/**
 * Read all contacts from XML file.
 * Returns newest first.
 */
function getAllContacts(): array {
    if (!file_exists(XML_FILE)) return [];

    $xml = simplexml_load_file(XML_FILE);
    if ($xml === false) return [];

    $contacts = [];
    foreach ($xml->contact as $c) {
        $contacts[] = [
            'id'        => (string) $c->id,
            'name'      => (string) $c->name,
            'email'     => (string) $c->email,
            'subject'   => (string) $c->subject,
            'message'   => (string) $c->message,
            'timestamp' => (string) $c->timestamp,
        ];
    }

    // Return newest first
    return array_reverse($contacts);
}

/**
 * Delete a single contact by its ID.
 */
function deleteContactFromXML(string $targetId): bool {
    if (!file_exists(XML_FILE)) return false;

    $xml = simplexml_load_file(XML_FILE);
    if ($xml === false) return false;

    foreach ($xml->contact as $contact) {
        if ((string) $contact->id === $targetId) {
            $dom = dom_import_simplexml($contact);
            $dom->parentNode->removeChild($dom);
            break;
        }
    }

    $domDoc = new DOMDocument('1.0', 'UTF-8');
    $domDoc->preserveWhiteSpace = false;
    $domDoc->formatOutput       = true;
    $domDoc->loadXML($xml->asXML());

    return $domDoc->save(XML_FILE) !== false;
}
?>
