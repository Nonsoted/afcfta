import Tool from './pages/Tool'

Nova.booting((app, store) => {
  Nova.inertia('Login', Tool)
  Nova.inertia('Custompages', Tool)
})
