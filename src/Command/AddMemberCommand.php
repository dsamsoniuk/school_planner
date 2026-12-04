<?php

namespace App\Command;

use App\Dto\CreateMemberInput;
use App\Entity\Member;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\MapInput;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:add-member',
    description: 'Simple add new member',
)]
class AddMemberCommand {
    public function __construct(
        private EntityManagerInterface $em,
        private LoggerInterface $logger
    ){}
    public function __invoke(
        #[MapInput] CreateMemberInput $inputDto,
        SymfonyStyle $io,
    ): int {

        try {
            $member = new Member();
            $member->setUsername($inputDto->username);
            $member->setAddress($inputDto->address);
            $this->em->persist($member);
            $this->em->flush();

            $io->success('Member added');
            return Command::SUCCESS;

        } catch (Exception $e) {
            $io->error('Something goes wrong, cant add member');

            $this->logger->error('Command, add member failed', [
                'code' => $e->getCode(),
                'message' => $e->getMessage(),
                'e' => $e,
            ]);
            return Command::FAILURE;
        }
    }
}
