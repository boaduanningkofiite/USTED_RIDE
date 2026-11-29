# GitHub Workflow and Evidence

## Repository setup
1. One member creates a GitHub repository named `usted-ride`.
2. Add all other members as collaborators.
3. Clone the repository to each member's computer.
4. Each member configures Git with their own name and email.

## Suggested branch strategy
- `main`: stable submission version.
- `develop`: integrated development branch.
- `feature/authentication`, `feature/bookings`, `feature/admin`, `feature/docs`: focused work branches.

## Example commands
```bash
git clone https://github.com/TEAM-USERNAME/usted-ride.git
cd USTED_RIDE
git checkout -b feature/bookings
git add .
git commit -m "Implement seat reservation workflow"
git push -u origin feature/bookings
```
Create a pull request into `develop`, request another member's review, and merge after tests pass. Merge `develop` into `main` for the final release.

## Contribution evidence
Each member should:
- Make commits from their own GitHub account.
- Use meaningful commit messages.
- Review at least one pull request.
- Contribute to code, testing or documentation.
- Keep a short contribution log.

Do not create fake commits or claim that another person's work was yours. The lecturer explicitly requests commit history from every member.
