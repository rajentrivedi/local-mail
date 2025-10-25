<?php

namespace Rajentrivedi\LocalMail\Driver;

use Stringable;
use App\Events\NewEmail;
use Illuminate\Support\Str;
use function Pest\Laravel\json;
use Symfony\Component\Mime\Email;
use Illuminate\Support\Facades\File;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mime\RawMessage;
use Rajentrivedi\LocalMail\Facades\LocalMail;
use Symfony\Component\Mailer\SentMessage;

use Rajentrivedi\LocalMail\Models\EmailMessage;
use Symfony\Component\Mime\MessageConverter;
use Symfony\Component\Mailer\Transport\TransportInterface;

class LocalMailTransport implements TransportInterface, Stringable
{
    public function send(RawMessage $message, ?Envelope $envelope = null): ?SentMessage
    {
        // Check if the message is an Email object to access email-specific methods
        $subject = '';
        $body = '';
        
        if ($message instanceof \Symfony\Component\Mime\Email) {
            $subject = $message->getSubject() ?? '';
            $body = $message->getHtmlBody() ?: $message->getTextBody() ?: $message->toString();
        } elseif ($message instanceof \Symfony\Component\Mime\Message) {
            // For Message instances (which includes Email), extract from headers
            $subject = $message->getHeaders()->get('Subject')?->getBody() ?? '';
            $body = $message->toString();
        } else {
            // For RawMessage that is not a Message instance, use toString() and try to parse
            $messageString = $message->toString();
            $subject = '';
            // Extract subject from the raw message string
            if (preg_match('/^Subject: (.+)$/mi', $messageString, $matches)) {
                $subject = trim($matches[1]);
            }
            $body = $messageString;
        }
        
        // Extract recipients from envelope or message headers
        if ($envelope) {
            $to = json_encode(array_map(fn($addr) => $addr->getAddress(), $envelope->getRecipients()));
            $from = json_encode([$envelope->getSender()->getAddress()]);
        } else {
            $to = json_encode([]);
            $from = json_encode([]);
        }

        if ($message instanceof \Symfony\Component\Mime\Email) {
            if (!$envelope) {
                $to = json_encode(array_map(fn($addr) => $addr->getAddress(), $message->getTo() ?: []));
                $from = json_encode(array_map(fn($addr) => $addr->getAddress(), $message->getFrom() ?: []));
            }
            $cc = json_encode(array_map(fn($addr) => $addr->getAddress(), $message->getCc() ?: []));
            $bcc = json_encode(array_map(fn($addr) => $addr->getAddress(), $message->getBcc() ?: []));
        } elseif ($message instanceof \Symfony\Component\Mime\Message) {
            $cc = json_encode($message->getHeaders()->get('Cc')?->getBody() ?: []);
            $bcc = json_encode($message->getHeaders()->get('Bcc')?->getBody() ?: []);
        } else {
            $messageString = $message->toString();
            $cc = '[]';
            $bcc = '[]';
            
            if (preg_match('/^Cc: (.+)$/mi', $messageString, $matches)) {
                $cc = json_encode([$matches[1]]) ?? [];
            }
            
            // Extract Bcc addresses from raw message string
            if (preg_match('/^Bcc: (.+)$/mi', $messageString, $matches)) {
                $bcc = json_encode([$matches[1]]) ?? [];
            }
        }
        $firstEmail = json_decode($to)[0] ?? null;
        $attachments = [];
        
        if ($message instanceof \Symfony\Component\Mime\Email) {
            foreach ($message->getAttachments() as $attachment) {
                if (!$attachment instanceof \Symfony\Component\Mime\Part\DataPart) continue;
                $array = collect($attachment)->toArray();
                $content = [];
                foreach($array as $key => $value) {
                   
                   if(is_object($value) && $value instanceof \Symfony\Component\Mime\Part\File) {
                    $content[] = $value;
                   }
                }
               
                $filePath = $content[0]->getPath();
                $headers = $attachment->getPreparedHeaders();

                $filename = $attachment->getFilename() ?: 'unknown';
                $contentType = $headers->get('Content-Type')?->getBody() ?? 'application/octet-stream';
                $disposition = $headers->getHeaderBody('Content-Disposition') ?? 'attachment';
                $contentId = $attachment->hasContentId() ? $attachment->getContentId() : null;
               
               if (!File::exists($filePath)) {
                    throw new \Exception("Source file not found at: {$filePath}");
                }

                // Read the file contents
                $fileContents = File::get($filePath);
                // Ensure destination directory exists
                $destinationPath = public_path('local-emails');
                File::ensureDirectoryExists($destinationPath, 0777, true);

                // Build full path for the new file
                $targetPath = $destinationPath . '/' . $filename;
                // Save the file
                File::put($targetPath, $fileContents);
                $downloadUrl = url('local-emails/' . $filename);
                $attachments[] = [
                    'filename' => $filename,
                    'file_path' => $downloadUrl,
                    'original_file_path' => $filePath,
                    'content_type' => $contentType,
                    'disposition' => $disposition,
                ];
            }
           
        }
        $msgId = Str::uuid(32)->toString();
        $email = EmailMessage::create([
            'message_id' => $msgId,
            'subject' => $subject,
            'body' => $body,
            'first_email' => $firstEmail,
            'to' => json_decode($to),
            'from' => json_decode($from),
            'cc' => json_decode($cc),
            'bcc' => json_decode($bcc),
            'attachments' => $attachments, // Attachments not easily accessible from envelope
        ]);
        // event(new NewEmail($firstEmail));
        return new SentMessage($message, $envelope ?? Envelope::create($message));
    }

    public function __toString(): string
    {
        return 'localMail';
    }
}