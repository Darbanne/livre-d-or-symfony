<?php

namespace App\MessageHandler;

use App\Message\CommentMessage;
use App\Repository\CommentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Workflow\WorkflowInterface;

#[AsMessageHandler]
class CommentMessageHandler
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private CommentRepository $commentRepository,
        private MessageBusInterface $bus,
        private WorkflowInterface $commentStateMachine ,
        private ?loggerInterface $logger = null
    ){
    }


    public function __invoke(CommentMessage $message){
        $comment = $this->commentRepository->find($message->getId());
        if(!$comment){
            return;
        }
       if ($this->commentStateMachine->can($comment,'accept')){
          $transition  = 'accept' ;
          $this->commentStateMachine->apply($comment,$transition);
          $this->entityManager->flush();
          $this->bus->dispatch($message);
       }
       elseif ($this->commentStateMachine->can($comment,'publish')|| $this->commentStateMachine->can($comment,'publish_ham') ){
            $this->commentStateMachine->apply($comment,$this->commentStateMachine->can($comment,'publish') ? 'publish' : 'publish_ham');
            $this->entityManager->flush();
       }
       elseif ($this->logger){
           $this->logger->debug('Dropping comment message', ['comment' => $comment->getId(), 'state' => $comment->getState()]);
       }

    }
}
