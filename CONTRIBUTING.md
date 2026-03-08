# Contributing to LakNews

Thank you for your interest in contributing to LakNews! This document provides guidelines and instructions for contributing to the project.

## Code of Conduct

- Be respectful and inclusive
- Accept constructive criticism gracefully
- Focus on what is best for the community
- Show empathy towards others

## Getting Started

1. Fork the repository
2. Clone your fork locally
3. Create a new branch for your feature
4. Make your changes
5. Commit with meaningful messages
6. Push to your fork
7. Submit a pull request

## Development Setup

```bash
# Clone the repository
git clone https://github.com/Lakkhitha/LakNews-php-web.git

# Navigate to directory
cd LakNews

# Set up local environment
cp .env.example .env
# Edit .env with your configuration
```

## Coding Standards

### PHP Code Style

- Use PSR-12 PHP coding standard
- Use 4 spaces for indentation
- Add docblocks to all functions
- Use meaningful variable names

```php
/**
 * Brief description of function
 * 
 * @param string $param1 Description
 * @param int $param2 Description
 * @return string Return value description
 */
public function myFunction($param1, $param2) {
    // Implementation
}
```

### Commit Messages

Follow conventional commits format:

```
type(scope): short description

Longer description explaining the change and why it was made.
```

Types:
- `feat`: A new feature
- `fix`: A bug fix
- `docs`: Documentation changes
- `style`: Code style changes (formatting, missing semicolons, etc)
- `refactor`: Code refactoring without feature changes
- `perf`: Performance improvements
- `test`: Adding or updating tests
- `chore`: Build process, dependencies, etc
- `security`: Security improvements

Examples:
```
feat(auth): add password reset functionality
fix(search): resolve pagination bug in search results
docs: update installation guide
security: implement CSRF token validation
```

## Making Changes

### For Bug Fixes
1. Create a descriptive branch: `fix/issue-description`
2. Include a test case that reproduces the bug
3. Fix the bug with minimal changes
4. Add comments explaining the fix

### For New Features
1. Create a descriptive branch: `feat/feature-name`
2. Follow the existing code structure
3. Add documentation for the feature
4. Include examples of usage
5. Update relevant configuration files

### For Documentation
1. Create a branch: `docs/documentation-update`
2. Ensure clarity and accuracy
3. Include code examples where relevant
4. Update table of contents if needed

## Testing

Before submitting your changes:

1. Test locally with various scenarios
2. Check for PHP errors and warnings
3. Test cross-browser compatibility (if UI changes)
4. Verify database queries work correctly
5. Test with different user roles (admin, user)

## Pull Request Guidelines

1. **Title**: Clear and descriptive
2. **Description**: Explain what, why, and how
3. **Related Issues**: Link to relevant issues
4. **Screenshots**: Include for UI changes
5. **Testing**: Describe testing performed
6. **Breaking Changes**: Clearly mark any breaking changes

Example PR description:
```markdown
## Description
Fixes #123 - Add user profile editing functionality

## Changes
- Added edit profile page
- Created database migration for new fields
- Added form validation
- Updated user dashboard

## Testing
- Tested with Firefox, Chrome, Safari
- Verified form validation with invalid inputs
- Confirmed changes save to database
- Tested profile update notifications

## Breaking Changes
None
```

## Review Process

1. Code review by maintainers
2. Feedback on changes if needed
3. CI/CD pipeline validation
4. Approval and merge

## Project Structure

```
LakNews/
├── admin/              # Admin panel files
├── assets/            # CSS, JavaScript, images
├── config/            # Configuration files
├── includes/          # Reusable components
├── logs/              # Application logs
├── cache/             # Cache files
└── *.php              # Main application files
```

## Architecture Guidelines

### MVC Pattern
- **Model**: Database queries and business logic
- **View**: HTML templates and presentation
- **Controller**: Request handling and routing

### Naming Conventions
- Classes: PascalCase (`SessionManager`, `ErrorHandler`)
- Functions: camelCase (`getUserById()`, `validateEmail()`)
- Constants: UPPER_CASE (`DB_NAME`, `SITE_URL`)
- Variables: camelCase (`$userName`, `$pageLimit`)

### Class Structure
```php
<?php

class ClassName {
    // Constants
    const CONSTANT = 'value';
    
    // Properties
    private $property;
    public $publicProperty;
    
    // Constructor
    public function __construct() {}
    
    // Public methods
    public function publicMethod() {}
    
    // Protected methods
    protected function protectedMethod() {}
    
    // Private methods
    private function privateMethod() {}
}
?>
```

## Adding Dependencies

If you need to add a new library:
1. Discuss in an issue first
2. Ensure it's actively maintained
3. Check license compatibility
4. Update composer.json and documentation

## Documentation

- Update relevant documentation files
- Add code comments for complex logic
- Include usage examples
- Update README if needed

## Performance Considerations

- Use the Cache class for frequently accessed data
- Minimize database queries
- Use indexes on frequently queried columns
- Optimize images and assets
- Lazy load when possible

## Security Considerations

- Always validate user input
- Escape output properly
- Use prepared statements
- Don't commit sensitive data
- Follow OWASP guidelines
- Review SECURITY.md guidelines

## Getting Help

- Check existing documentation
- Search closed issues
- Ask in discussions
- Create a new issue with details

## License

By contributing, you agree that your contributions will be licensed under the same license as the project.

## Questions?

Feel free to open an issue or discussion for questions!

Thank you for contributing to LakNews! 🎉

