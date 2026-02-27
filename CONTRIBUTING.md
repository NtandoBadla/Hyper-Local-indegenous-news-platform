# Contributing Guidelines

Thank you for your interest in contributing to the Hyper-Local Indigenous News Platform!

## Code of Conduct

- Respect indigenous languages and cultures
- Prioritize community safety and accuracy
- Never compromise on editorial integrity
- Maintain user privacy and data security

## Development Workflow

### 1. Fork and Clone
```bash
git clone <your-fork-url>
cd Hyper-Local-indegenous-news-platform
```

### 2. Create Feature Branch
```bash
git checkout -b feature/your-feature-name
```

### 3. Make Changes
- Follow existing code style
- Write meaningful commit messages
- Add tests for new features
- Update documentation

### 4. Test Your Changes
```bash
# Backend tests
cd apps/backend
php artisan test

# Frontend tests
cd apps/frontend
npm test

# AI service tests
cd apps/ai-service
pytest
```

### 5. Submit Pull Request
- Describe your changes clearly
- Reference related issues
- Ensure all tests pass
- Request review from maintainers

## Coding Standards

### Backend (Laravel)
- Follow PSR-12 coding standard
- Use type hints for parameters and return types
- Write PHPDoc comments for public methods
- Keep controllers thin, use service classes

### Frontend (React)
- Use TypeScript for type safety
- Follow React hooks best practices
- Use functional components
- Keep components small and focused
- Use Tailwind utility classes

### AI Service (Python)
- Follow PEP 8 style guide
- Use type hints
- Write docstrings for functions
- Keep functions pure when possible

## Commit Message Format

```
type(scope): subject

body

footer
```

**Types:**
- feat: New feature
- fix: Bug fix
- docs: Documentation changes
- style: Code style changes
- refactor: Code refactoring
- test: Test additions or changes
- chore: Build process or auxiliary tool changes

**Example:**
```
feat(reports): add audio transcription support

Integrate Whisper API for automatic audio transcription
in IsiZulu and IsiXhosa languages.

Closes #123
```

## Testing Requirements

### Backend
- Unit tests for models and services
- Feature tests for API endpoints
- Minimum 80% code coverage

### Frontend
- Component tests with React Testing Library
- Integration tests for critical flows
- E2E tests for user journeys

### AI Service
- Unit tests for all endpoints
- Mock external API calls
- Test edge cases and error handling

## Documentation

- Update README.md for new features
- Add API documentation for new endpoints
- Include inline code comments for complex logic
- Update ARCHITECTURE.md for structural changes

## Language Support

When adding language features:
- Prioritize IsiZulu and IsiXhosa
- Ensure proper UTF-8 encoding
- Test with native speakers when possible
- Respect cultural context and nuances

## Security

- Never commit credentials or secrets
- Validate all user inputs
- Sanitize data before storage
- Follow OWASP security guidelines
- Report security issues privately

## Performance

- Optimize database queries
- Minimize API calls
- Compress media files
- Consider low-bandwidth users
- Test on slow connections

## Accessibility

- Follow WCAG 2.1 AA standards
- Test with screen readers
- Ensure keyboard navigation
- Use semantic HTML
- Provide alt text for images

## Review Process

1. Automated tests must pass
2. Code review by at least one maintainer
3. Documentation review
4. Security review for sensitive changes
5. Performance impact assessment

## Getting Help

- Open an issue for bugs
- Use discussions for questions
- Join our community chat
- Read existing documentation

## License

By contributing, you agree that your contributions will be licensed under the project's license.

## Recognition

Contributors will be recognized in:
- CONTRIBUTORS.md file
- Release notes
- Project documentation

Thank you for helping build a platform that empowers indigenous communities! 🌍
