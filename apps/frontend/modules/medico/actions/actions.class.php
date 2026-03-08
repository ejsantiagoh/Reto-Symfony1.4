<?php

/**
 * medico actions.
 *
 * @package    softwaremedico
 * @subpackage medico
 * @author     Your name here
 * @version    SVN: $Id: actions.class.php 23810 2009-11-12 11:07:44Z Kris.Wallsmith $
 */
class medicoActions extends sfActions
{
    public function executeIndex(sfWebRequest $request)
  {
    $this->pager = new sfDoctrinePager('Medico', 10);
    $this->pager->setQuery(Doctrine_Query::create()->from('Medico m')->orderBy('m.apellido ASC'));
    $this->pager->setPage($request->getParameter('page', 1));
    $this->pager->init();

    // Variable que usa el template
    $this->medicos = $this->pager->getResults();
  }

  public function executeNew(sfWebRequest $request)
  {
    $this->form = new MedicoForm();
  }

  public function executeCreate(sfWebRequest $request)
  {
    $this->forward404Unless($request->isMethod(sfRequest::POST));

    $this->form = new MedicoForm();

    $this->processForm($request, $this->form);

    $this->setTemplate('new');
  }

  public function executeEdit(sfWebRequest $request)
  {
    $this->forward404Unless($medico = Doctrine_Core::getTable('Medico')->find(array($request->getParameter('id'))), sprintf('Object medico does not exist (%s).', $request->getParameter('id')));
    $this->form = new MedicoForm($medico);
  }

  public function executeUpdate(sfWebRequest $request)
  {
    $this->forward404Unless($request->isMethod(sfRequest::POST) || $request->isMethod(sfRequest::PUT));
    $this->forward404Unless($medico = Doctrine_Core::getTable('Medico')->find(array($request->getParameter('id'))), sprintf('Object medico does not exist (%s).', $request->getParameter('id')));
    $this->form = new MedicoForm($medico);

    $this->processForm($request, $this->form);

    $this->setTemplate('edit');
  }

  public function executeDelete(sfWebRequest $request)
  {
    $request->checkCSRFProtection();

    $this->forward404Unless($medico = Doctrine_Core::getTable('Medico')->find(array($request->getParameter('id'))), sprintf('Object medico does not exist (%s).', $request->getParameter('id')));
    $medico->delete();

    $this->redirect('medico/index');
  }

  protected function processForm(sfWebRequest $request, sfForm $form)
  {
    $form->bind($request->getParameter($form->getName()), $request->getFiles($form->getName()));
    if ($form->isValid())
    {
      $medico = $form->save();

      $this->redirect('medico/edit?id='.$medico->getId());
    }
  }
}
